<?php
/**
 * Back to Top
 * Automatically loaded by Zen Cart's template jscript loader.
 */
?>
<script>
(function () {
  'use strict';

  function init() {
    if (document.getElementById('rcr-back-to-top')) return;

    // Create accessible navigation landmark
    var landmark = document.createElement('nav');
    landmark.id = 'rcr-back-to-top-landmark';
    landmark.setAttribute('aria-label', 'Back to top navigation');

    // Create Back to Top button
    var button = document.createElement('button');
    button.id = 'rcr-back-to-top';
    button.type = 'button';
    button.setAttribute('aria-label', 'Back to top');
    button.setAttribute('title', 'Back to top');
    button.textContent = '\u2191';

    landmark.appendChild(button);
    document.body.appendChild(landmark);

    var cart = null;
    var cartObserver = new MutationObserver(update);
    var resizeObserver = 'ResizeObserver' in window ? new ResizeObserver(positionBackToTop) : null;

    function findCart() {
      var current = document.getElementById('floatingCartBar');
      if (current === cart) return;
      cartObserver.disconnect();
      if (resizeObserver) resizeObserver.disconnect();
      cart = current;
      if (cart) {
        cartObserver.observe(cart, { attributes: true, attributeFilter: ['class', 'style', 'hidden'] });
        if (resizeObserver) resizeObserver.observe(cart);
      }
    }

    // Automatically position above floating cart
    function positionBackToTop() {
      findCart();
      var bottom = 20;

      if (cart && !cart.hidden && getComputedStyle(cart).visibility !== 'hidden' && getComputedStyle(cart).display !== 'none' && Number(getComputedStyle(cart).opacity) > 0) {
        var rect = cart.getBoundingClientRect();

        if (rect.height > 0 && rect.top < window.innerHeight && rect.bottom > 0) {
          bottom = Math.max(
            20,
            window.innerHeight - rect.top + 10
          );
        }
      }

      landmark.style.position = 'fixed';
      landmark.style.bottom = bottom + 'px';
      landmark.style.right = '20px';
      landmark.style.zIndex = '10001';

      // Button is positioned by the landmark
      button.style.position = 'relative';
      button.style.bottom = 'auto';
      button.style.right = 'auto';
    }

    // Show button after scrolling
    function update() {
      button.classList.toggle(
        'rcr-visible',
        window.scrollY > 300
      );

      positionBackToTop();
    }

    window.addEventListener('scroll', update, {
      passive: true
    });

    window.addEventListener('resize', update);

    // Detect a floating cart inserted after initialization.
    new MutationObserver(function () {
      if (document.getElementById('floatingCartBar') !== cart) update();
    }).observe(document.body, { childList: true, subtree: true });

    document.addEventListener('transitionend', function (event) {
      if (event.target === cart) positionBackToTop();
    });

    update();

    // Suppress the floating cart until scrolling has settled.
    var restoreTimer;
    var scrollingToTop = false;

    function restoreCart() {
      clearTimeout(restoreTimer);
      scrollingToTop = false;
      document.body.classList.remove('rcr-scrolling-to-top');
      update();
    }

    function scheduleRestore() {
      if (!scrollingToTop) return;
      clearTimeout(restoreTimer);
      restoreTimer = setTimeout(restoreCart, 180);
    }

    window.addEventListener('scroll', scheduleRestore, { passive: true });

    // Scroll to top
    button.addEventListener('click', function () {
      if (document.body.id === 'productinfoBody') {
        scrollingToTop = true;
        document.body.classList.add('rcr-scrolling-to-top');
        scheduleRestore();
      }
      window.scrollTo({
        top: 0,
        behavior: window.matchMedia(
          '(prefers-reduced-motion: reduce)'
        ).matches ? 'auto' : 'smooth'
      });
    });
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
  } else {
    init();
  }
})();
</script>
