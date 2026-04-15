$(function () {
  const $hamburger = $('#js-hamburger');
  const $drawer = $('#js-drawer');
  const $close = $('#js-close');
  const $overlay = $('#js-overlay');
  const $drawerLinks = $('#js-drawer a');

  function openDrawer() {
    $hamburger.addClass('is-active');
    $drawer.addClass('is-active');
    $overlay.addClass('is-active');
    $('body').addClass('is-fixed');
  }

  function closeDrawer() {
    $hamburger.removeClass('is-active');
    $drawer.removeClass('is-active');
    $overlay.removeClass('is-active');
    $('body').removeClass('is-fixed');
  }

  function toggleDrawer() {
    if ($drawer.hasClass('is-active')) {
      closeDrawer();
    } else {
      openDrawer();
    }
  }

  $hamburger.on('click', function () {
    toggleDrawer();
  });

  $close.on('click', function () {
    closeDrawer();
  });

  $overlay.on('click', function () {
    closeDrawer();
  });

  $drawerLinks.on('click', function () {
    closeDrawer();
  });
});