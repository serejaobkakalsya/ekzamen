document.addEventListener('DOMContentLoaded', function() {
  var sliders = document.querySelectorAll('.slider-container');

  sliders.forEach(function(slider) {
    var slides = slider.querySelectorAll('.slider-slide');
    var dotsContainer = slider.querySelector('.slider-dots');
    var prevBtn = slider.querySelector('.slider-arrow.prev');
    var nextBtn = slider.querySelector('.slider-arrow.next');
    var current = 0;

    if (slides.length === 0) return;

    slides.forEach(function(_, i) {
      var dot = document.createElement('span');
      dot.className = 'slider-dot' + (i === 0 ? ' active' : '');
      dot.addEventListener('click', function() { goTo(i); });
      dotsContainer.appendChild(dot);
    });

    function goTo(index) {
      slides.forEach(function(s) { s.classList.remove('active'); });
      slider.querySelectorAll('.slider-dot').forEach(function(d) { d.classList.remove('active'); });
      current = (index + slides.length) % slides.length;
      slides[current].classList.add('active');
      slider.querySelectorAll('.slider-dot')[current].classList.add('active');
    }

    if (prevBtn) {
      prevBtn.addEventListener('click', function() { goTo(current - 1); });
    }
    if (nextBtn) {
      nextBtn.addEventListener('click', function() { goTo(current + 1); });
    }

    setInterval(function() { goTo(current + 1); }, 3000);
  });
});
