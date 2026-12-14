/* Trimiterea cererii de discuție și verificarea Turnstile. */
(function () {
  'use strict';

  var form = document.querySelector('[data-form="discussion"]');
  if (!form || !window.academiaContact) return;

  var copy = window.academiaContact;
  var challenge = form.querySelector('[data-academia-turnstile]');
  var widget;
  var challengeStatus;
  var retryButton;
  var widgetId;
  var challengeTimeout;
  var interactive = false;
  var token = '';

  if (window.crypto && typeof window.crypto.randomUUID === 'function') {
    form.elements.request_id.value = window.crypto.randomUUID();
  }

  window.addEventListener('pageshow', function (event) {
    if (event.persisted && form.hidden) window.location.reload();
  });

  function setChallengeStatus(message, failed) {
    challengeStatus.hidden = !message;
    challengeStatus.textContent = message;
    challengeStatus.classList.toggle('field__error', failed);
    retryButton.hidden = !failed;
  }

  function failChallenge() {
    window.clearTimeout(challengeTimeout);
    token = '';
    setChallengeStatus(copy.checkError, true);
  }

  function verify() {
    token = '';
    interactive = false;
    setChallengeStatus(copy.checking, false);
    window.clearTimeout(challengeTimeout);
    challengeTimeout = window.setTimeout(function () {
      setChallengeStatus(interactive ? copy.completeCheck : copy.checkSlow, false);
      retryButton.hidden = false;
    }, 20000);
    if (widgetId !== undefined) {
      try {
        window.turnstile.reset(widgetId);
      } catch (error) {
        failChallenge();
      }
      return;
    }

    function render() {
      try {
        widgetId = window.turnstile.render(widget, {
          sitekey: widget.dataset.sitekey,
          language: 'ro',
          size: widget.clientWidth < 300 ? 'compact' : 'flexible',
          retry: 'never',
          'refresh-expired': 'manual',
          'refresh-timeout': 'manual',
          callback: function (response) {
            window.clearTimeout(challengeTimeout);
            token = response;
            var wasFocused = challengeStatus === document.activeElement;
            setChallengeStatus('', false);
            if (wasFocused) form.querySelector('[type=submit]').focus();
          },
          'before-interactive-callback': function () {
            interactive = true;
            setChallengeStatus(copy.completeCheck, false);
          },
          'error-callback': failChallenge,
          'unsupported-callback': failChallenge,
          'expired-callback': failChallenge,
          'timeout-callback': failChallenge
        });
      } catch (error) {
        failChallenge();
      }
    }

    if (window.turnstile) {
      render();
      return;
    }

    var script = document.createElement('script');
    script.src = 'https://challenges.cloudflare.com/turnstile/v0/api.js?render=explicit';
    script.async = true;
    script.onload = function () {
      window.clearTimeout(timeout);
      if (window.turnstile) render();
      else failChallenge();
    };
    function scriptFailed() {
      window.clearTimeout(timeout);
      script.onload = null;
      script.remove();
      failChallenge();
    }
    script.onerror = scriptFailed;
    var timeout = window.setTimeout(scriptFailed, 15000);
    document.head.appendChild(script);
  }

  async function send(data) {
    var body = new URLSearchParams(data);
    body.set('ajax', '1');
    if (challenge) body.set('cf-turnstile-response', token);

    var controller = new AbortController();
    var timeout = window.setTimeout(function () { controller.abort(); }, 25000);
    var result;
    try {
      var response = await fetch(form.getAttribute('action'), { method: 'POST', body: body, credentials: 'same-origin', signal: controller.signal });
      result = await response.json();
      if (response.ok && result.success === true && result.data && result.data.redirect) return result.data;
      if (result.data && result.data.code === 'turnstile' && challenge) {
        failChallenge();
        challengeStatus.focus();
        return;
      }
    } catch (error) {
      // Cererea poate fi reluată cu aceleași date și cu același identificator.
    } finally {
      window.clearTimeout(timeout);
    }

    if (challenge) verify();
    throw new Error(result && result.data && result.data.message || copy.sendError);
  }

  if (challenge) {
    widget = challenge.querySelector('[data-turnstile-widget]');
    challengeStatus = challenge.querySelector('[data-turnstile-status]');
    retryButton = challenge.querySelector('[data-turnstile-retry]');
    retryButton.addEventListener('click', function () {
      verify();
      if (!challengeStatus.hidden) challengeStatus.focus();
    });
    verify();
  }

  form.addEventListener('conversion:submit', function (event) {
    if (challenge && !token) {
      if (challengeStatus.hidden) setChallengeStatus(copy.checking, false);
      if (!challengeStatus.classList.contains('field__error')) challengeStatus.textContent = copy.completeCheck;
      challengeStatus.focus();
      event.preventDefault();
      return;
    }

    event.detail.pendingLabel = copy.sending;
    event.detail.submit = function () { return send(event.detail.data); };
  });
})();
