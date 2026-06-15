document.addEventListener('DOMContentLoaded', function() {
  var slides = document.querySelectorAll('.slide');
  if (slides.length === 0) return;

  var current = 0;
  var dotsContainer = document.querySelector('.slider-dots');

  slides.forEach(function(_, i) {
    var dot = document.createElement('span');
    dot.className = 'dot' + (i === 0 ? ' active' : '');
    dot.addEventListener('click', function() { goToSlide(i); });
    dotsContainer.appendChild(dot);
  });

  function goToSlide(index) {
    slides.forEach(function(s) { s.classList.remove('active'); });
    document.querySelectorAll('.dot').forEach(function(d) { d.classList.remove('active'); });
    current = (index + slides.length) % slides.length;
    slides[current].classList.add('active');
    document.querySelectorAll('.dot')[current].classList.add('active');
  }

  window.nextSlide = function() { goToSlide(current + 1); };
  window.prevSlide = function() { goToSlide(current - 1); };

  setInterval(function() { goToSlide(current + 1); }, 3000);
});
