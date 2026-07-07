document.addEventListener('DOMContentLoaded', function () {

  // ─── Confirm Delete ───
  document.querySelectorAll('.btn-delete').forEach(function (btn) {
    btn.addEventListener('click', function (e) {
      if (!confirm('Apakah Anda yakin ingin menghapus data ini?')) {
        e.preventDefault();
      }
    });
  });

  // ─── Auto-dismiss alerts ───
  document.querySelectorAll('.alert').forEach(function (alert) {
    setTimeout(function () {
      alert.style.transition = 'all 0.5s ease';
      alert.style.opacity = '0';
      alert.style.transform = 'translateY(-10px)';
      setTimeout(function () {
        if (alert.parentNode) alert.remove();
      }, 500);
    }, 4000);
  });

  // ─── Stat card counter animation ───
  document.querySelectorAll('.stat-value').forEach(function (el) {
    var text = el.textContent.trim();
    var isRupiah = text.startsWith('Rp');
    var numText = text.replace(/[^0-9]/g, '');
    var targetNum = parseInt(numText) || 0;

    if (targetNum > 0 && targetNum < 99999999) {
      var duration = 800;
      var startTime = null;

      function animate(timestamp) {
        if (!startTime) startTime = timestamp;
        var progress = Math.min((timestamp - startTime) / duration, 1);
        var eased = 1 - Math.pow(1 - progress, 3);
        var current = Math.floor(eased * targetNum);

        if (isRupiah) {
          el.textContent = 'Rp ' + current.toLocaleString('id-ID');
        } else {
          el.textContent = current.toLocaleString('id-ID');
        }

        if (progress < 1) {
          requestAnimationFrame(animate);
        } else {
          if (isRupiah) el.textContent = text;
        }
      }
      requestAnimationFrame(animate);
    }
  });

  // ─── Password show/hide toggle ───
  document.querySelectorAll('.toggle-password').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var targetId = this.getAttribute('data-target');
      var input = document.getElementById(targetId);
      if (input) {
        var icon = this.querySelector('i');
        if (input.type === 'password') {
          input.type = 'text';
          icon.className = 'bi bi-eye-slash';
        } else {
          input.type = 'password';
          icon.className = 'bi bi-eye';
        }
      }
    });
  });

  // ─── Ripple effect on buttons and cards ───
  document.querySelectorAll('.btn, .data-card, .bottom-nav-item').forEach(function (el) {
    el.addEventListener('click', function (e) {
      var rect = this.getBoundingClientRect();
      var x = (e.clientX || e.touches?.[0]?.clientX || rect.left + rect.width / 2) - rect.left;
      var y = (e.clientY || e.touches?.[0]?.clientY || rect.top + rect.height / 2) - rect.top;
      var size = Math.max(rect.width, rect.height) * 2;
      var ripple = document.createElement('span');
      ripple.className = 'ripple';
      ripple.style.cssText = 'left:' + x + 'px;top:' + y + 'px;width:' + size + 'px;height:' + size + 'px;';
      this.appendChild(ripple);
      setTimeout(function () { ripple.remove(); }, 500);
    });
  });

  // ─── Touch feedback: add haptic-like shrink on data cards ───
  document.querySelectorAll('.data-card').forEach(function (card) {
    card.addEventListener('touchstart', function () {
      this.style.transform = 'scale(0.98)';
    }, { passive: true });

    card.addEventListener('touchend', function () {
      this.style.transform = 'scale(1)';
    }, { passive: true });
  });

  // ─── Smooth table row hover for desktop ───
  document.querySelectorAll('.table tbody tr').forEach(function (row) {
    row.addEventListener('mouseenter', function () {
      this.style.transform = 'scale(1.005)';
    });
    row.addEventListener('mouseleave', function () {
      this.style.transform = 'scale(1)';
    });
  });

});
