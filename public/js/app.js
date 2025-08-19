document.addEventListener("DOMContentLoaded", function() {
  const menuToggle = document.getElementById('menuToggle');
  const drawer = document.getElementById('drawer');

  if (menuToggle && drawer) {
      menuToggle.addEventListener('click', function(e) {
          e.stopPropagation(); // بٹن کے کلک ایونٹ کو باہر تک نہ جانے دے
          if (!drawer.classList.contains('open')) {
              drawer.classList.add('open');
              menuToggle.classList.add('active');
              // 5 سیکنڈ کے بعد خود بخود بند ہونے کا وقت
              setTimeout(() => {
                  drawer.classList.remove('open');
                  drawer.classList.add('close');
                  menuToggle.classList.remove('active');
                  setTimeout(() => drawer.classList.remove('close'), 700); // اینیمیشن مکمل ہونے کا وقت
              }, 5000); // 5 سیکنڈ تک کھلا رہے
          }
      });

      // ہر کلک پر ڈرائر بند کرنے کے لیے
      document.addEventListener('click', function(e) {
          // اگر ڈرائر کھلا ہو اور کلک باہر یا اندر کہیں بھی ہو تو بند کرو
          if (drawer.classList.contains('open')) {
              drawer.classList.remove('open');
              drawer.classList.add('close');
              menuToggle.classList.remove('active');
              setTimeout(() => drawer.classList.remove('close'), 700); // اینیمیشن مکمل ہونے کا وقت
          }
      });

      // بٹن کو کھولنے کے لیے اسے دوبارہ کلک کرنے کی اجازت دیں
      menuToggle.addEventListener('click', function(e) {
          e.stopPropagation(); // بٹن کے کلک کو دوبارہ کنٹرول کریں
          if (!drawer.classList.contains('open')) {
              drawer.classList.add('open');
              menuToggle.classList.add('active');
              setTimeout(() => {
                  drawer.classList.remove('open');
                  drawer.classList.add('close');
                  menuToggle.classList.remove('active');
                  setTimeout(() => drawer.classList.remove('close'), 700);
              }, 5000);
          }
      }, { capture: true }); // ایونٹ کیپچر فیز میں سنو
  }

  // کسٹم کursor
  document.addEventListener('mousemove', (e) => {
      document.body.style.setProperty('--mouse-x', `${e.clientX}px`);
      document.body.style.setProperty('--mouse-y', `${e.clientY}px`);
  });

  document.addEventListener('mouseover', (e) => {
      if (e.target.tagName === 'A' || e.target.tagName === 'BUTTON') {
          document.body.classList.add('cursor-hover');
      } else {
          document.body.classList.remove('cursor-hover');
      }
  });

  // فعال مینو آئٹم ہائی لائٹ کریں
  const currentPath = window.location.pathname;
  document.querySelectorAll('.menu-item').forEach(item => {
      const href = item.getAttribute('href');
      if (href === currentPath) {
          item.classList.add('active');
      }
  });
});