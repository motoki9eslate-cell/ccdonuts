$(function() {
    $('.hamburger').on('click', function() {
      console.log('Hamburger clicked');
        // メニューを開閉する処理（クラスの付け外しなど）
        $(this).toggleClass('is-ctive');
        $('.drawer-menu').toggleClass('is-active');
    });

   // 2. 閉じるボタン（×）をクリックして閉じる
    $('#js-close').on('click', function() {
        $('#js-hamburger').removeClass('is-active');
        $('#js-drawer').removeClass('is-active');
        $('#js-overlay').removeClass('is-active');
    });

  // メニュー内のリンクをクリックしたらメニューを閉じる
  $('#js-drawer a').on('click', function () {
    $('#js-hamburger').removeClass('is-active');
    $('#js-drawer').removeClass('is-active');
    $('#js-overlay').removeClass('is-active');
  });
});
