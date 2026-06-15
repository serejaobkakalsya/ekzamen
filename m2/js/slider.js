document.addEventListener('DOMContentLoaded', function() {
  var sliders = document.querySelectorAll('.slider-container');

  sliders.forEach(function(slider) {
    var slides = slider.querySelectorAll('.slider-slide');
    var dotsContainer = slider.querySelector('.slider-dots');
    var prevBtn = slider.querySelector('.slider-arrow.prev');
    var nextBtn = slider.querySelector('.slider-arrow.next');
    var current = 0;
    var interval;

    if (slides.length === 0) return;

    slides.forEach(function(_, i) {
      var dot = document.createElement('span');
      dot.className = 'slider-dot' + (i === 0 ? ' active' : '');
      dot.setAttribute('data-index', i);
      dot.addEventListener('click', function() {
        goTo(parseInt(this.getAttribute('data-index')));
      });
      dotsContainer.appendChild(dot);
    });

    function goTo(index) {
      slides.forEach(function(s) { s.classList.remove('active'); });
      slider.querySelectorAll('.slider-dot').forEach(function(d) { d.classList.remove('active'); });
      current = (index + slides.length) % slides.length;
      slides[current].classList.add('active');
      slider.querySelectorAll('.slider-dot')[current].classList.add('active');
    }

    function resetInterval() {
      clearInterval(interval);
      interval = setInterval(function() { goTo(current + 1); }, 3000);
    }

    if (prevBtn) {
      prevBtn.addEventListener('click', function() { goTo(current - 1); resetInterval(); });
    }
    if (nextBtn) {
      nextBtn.addEventListener('click', function() { goTo(current + 1); resetInterval(); });
    }

    interval = setInterval(function() { goTo(current + 1); }, 3000);
  });
});
