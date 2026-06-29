(function () {
  'use strict';

  var state = {
    cfg: null,
    contextKey: null,
    intervalTick: null,
    intervalFlush: null,
    running: true,
    visibleSeconds: 0,
    unsentSeconds: 0,
    lastTick: Date.now(),
    lastActivity: Date.now(),
    ticketClass: null,
    ticketId: null
  };

  function getQueryParam(name) {
    return new URLSearchParams(window.location.search).get(name);
  }

  function getExistingWidget() {
    return document.getElementById('ticket-screen-time-widget');
  }

  function removeWidget() {
    var widget = getExistingWidget();
    if (widget && widget.parentNode) {
      widget.parentNode.removeChild(widget);
    }
  }

  function clearIntervals() {
    if (state.intervalTick) {
      clearInterval(state.intervalTick);
      state.intervalTick = null;
    }
    if (state.intervalFlush) {
      clearInterval(state.intervalFlush);
      state.intervalFlush = null;
    }
  }

  function isAllowedTicketClass(className, allowedTicketClasses) {
    if (!className) { return false; }
    return (allowedTicketClasses || ['Ticket']).indexOf(className) !== -1;
  }

  function getObjectContext(cfg) {
    var className = getQueryParam('class');
    var objectId = getQueryParam('id');

    // iTop object details pages can be refreshed dynamically. Prefer explicit URL
    // parameters but fall back to common hidden fields when the object is edited.
    if (!className) {
      var classInput = document.querySelector('input[name="class"], input[name="class_name"], input[name="operation_class"]');
      if (classInput) { className = classInput.value; }
    }
    if (!objectId) {
      var idInput = document.querySelector('input[name="id"], input[name="object_id"], input[name="key"]');
      if (idInput) { objectId = idInput.value; }
    }

    if (!isAllowedTicketClass(className, cfg.ticketClasses)) {
      return null;
    }
    if (!objectId || !String(objectId).match(/^\d+$/) || parseInt(objectId, 10) <= 0) {
      return null;
    }

    return {
      className: className,
      objectId: String(parseInt(objectId, 10)),
      key: className + ':' + String(parseInt(objectId, 10))
    };
  }

  function formatSeconds(total) {
    total = Math.max(0, parseInt(total || 0, 10));
    var h = Math.floor(total / 3600);
    var m = Math.floor((total % 3600) / 60);
    var s = total % 60;
    return String(h).padStart(2, '0') + ':' + String(m).padStart(2, '0') + ':' + String(s).padStart(2, '0');
  }

  function postForm(url, data) {
    var body = new URLSearchParams();
    Object.keys(data).forEach(function (key) { body.append(key, data[key]); });
    return fetch(url, {
      method: 'POST',
      credentials: 'same-origin',
      headers: {'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8'},
      body: body.toString(),
      keepalive: true
    });
  }

  function flush() {
    if (state.unsentSeconds <= 0 || !state.ticketClass || !state.ticketId || !state.cfg || !state.cfg.endpoint) { return; }
    var delta = state.unsentSeconds;
    state.unsentSeconds = 0;
    postForm(state.cfg.endpoint, {
      operation: 'heartbeat',
      'class': state.ticketClass,
      id: state.ticketId,
      delta: delta
    }).catch(function () {
      state.unsentSeconds += delta;
    });
  }

  function stopTimer() {
    flush();
    clearIntervals();
    state.contextKey = null;
    state.ticketClass = null;
    state.ticketId = null;
    state.visibleSeconds = 0;
    state.unsentSeconds = 0;
    removeWidget();
  }

  function startTimer(ctx) {
    stopTimer();

    var heartbeat = Math.max(5, parseInt(state.cfg.heartbeatSeconds || 15, 10));
    var idleTimeout = Math.max(60, parseInt(state.cfg.idleTimeoutSeconds || 300, 10));

    state.contextKey = ctx.key;
    state.ticketClass = ctx.className;
    state.ticketId = ctx.objectId;
    state.running = true;
    state.visibleSeconds = 0;
    state.unsentSeconds = 0;
    state.lastTick = Date.now();
    state.lastActivity = Date.now();

    var widget = document.createElement('div');
    widget.id = 'ticket-screen-time-widget';
    widget.setAttribute('data-ticket-class', ctx.className);
    widget.setAttribute('data-ticket-id', ctx.objectId);
    widget.innerHTML = '<button type="button" id="ticket-screen-time-toggle" title="Pause / reprise">⏸</button><span id="ticket-screen-time-value">00:00:00</span>';
    document.body.appendChild(widget);

    var value = document.getElementById('ticket-screen-time-value');
    var button = document.getElementById('ticket-screen-time-toggle');

    function setRunning(running) {
      state.running = !!running;
      button.textContent = state.running ? '⏸' : '▶';
      widget.classList.toggle('paused', !state.running);
      state.lastTick = Date.now();
    }

    button.addEventListener('click', function () { setRunning(!state.running); });

    state.intervalTick = setInterval(function () {
      var currentCtx = getObjectContext(state.cfg);
      if (!currentCtx || currentCtx.key !== state.contextKey) {
        stopTimer();
        return;
      }

      var now = Date.now();
      var elapsed = Math.floor((now - state.lastTick) / 1000);
      state.lastTick = now;

      var isActiveTab = !document.hidden;
      var isNotIdle = ((now - state.lastActivity) / 1000) <= idleTimeout;

      if (state.running && isActiveTab && isNotIdle && elapsed > 0) {
        state.visibleSeconds += elapsed;
        state.unsentSeconds += elapsed;
        value.textContent = formatSeconds(state.visibleSeconds);
      }
    }, 1000);

    state.intervalFlush = setInterval(flush, heartbeat * 1000);
  }

  function activity() { state.lastActivity = Date.now(); }
  ['mousemove', 'keydown', 'mousedown', 'touchstart', 'scroll', 'input', 'change'].forEach(function (evt) {
    document.addEventListener(evt, activity, {passive: true, capture: true});
  });

  function ensureCurrentPageState() {
    if (!state.cfg) { return; }
    var ctx = getObjectContext(state.cfg);
    if (!ctx) {
      stopTimer();
      return;
    }
    if (ctx.key !== state.contextKey) {
      startTimer(ctx);
    }
  }

  function hookNavigationEvents() {
    if (window.TicketScreenTimeNavigationHooked) { return; }
    window.TicketScreenTimeNavigationHooked = true;

    ['pushState', 'replaceState'].forEach(function (methodName) {
      var original = history[methodName];
      if (typeof original === 'function') {
        history[methodName] = function () {
          var ret = original.apply(this, arguments);
          setTimeout(ensureCurrentPageState, 0);
          return ret;
        };
      }
    });
    window.addEventListener('popstate', function () { setTimeout(ensureCurrentPageState, 0); });
  }

  window.TicketScreenTime = {
    init: function (cfg) {
      state.cfg = cfg || {};
      hookNavigationEvents();
      ensureCurrentPageState();
    }
  };

  window.addEventListener('beforeunload', flush);
  document.addEventListener('visibilitychange', function () {
    if (document.hidden) { flush(); }
    state.lastTick = Date.now();
  });
}());
