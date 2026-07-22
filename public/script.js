const swiper=new Swiper('.swiper', {
  loop: true,
  pagination: {
    el: '.swiper-pagination',
    type: 'bullets',
    clickable: true,
  },
  spaceBetween: 20,
  slidesPerView: 1,
  allowTouchMove: true,
  dynamicBullets: true,
   breakpoints: {


    1124: {
      slidesPerView: 1.2,
      spaceBetween: 20,
    }}
});

const next = document.querySelector('#next');
const prev = document.querySelector('#prev');

prev.addEventListener('click', function () {
  console.log('клик по стрелке назад')
  swiper.slidePrev(300);
});

next.addEventListener('click', function () {
  console.log('клик по стрелке вперед')
  swiper.slideNext(300);
});


