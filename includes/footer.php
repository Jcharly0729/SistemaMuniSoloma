  </main>
  
  <!-- Scripts de Bootstrap -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  
  <!-- Scripts personalizados -->
  <script>
      // Marcar enlace activo en el sidebar
      document.addEventListener('DOMContentLoaded', function() {
          const currentPage = window.location.pathname.split('/').pop();
          const sidebarLinks = document.querySelectorAll('.sidebar .nav-link');
          
          sidebarLinks.forEach(link => {
              if (link.getAttribute('href') === currentPage) {
                  link.classList.add('active');
              }
          });
      });
      
      // Tooltips de Bootstrap
      var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
      var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
          return new bootstrap.Tooltip(tooltipTriggerEl);
      });
      
      // Confirmaciones de eliminación
      document.querySelectorAll('[data-confirm]').forEach(function(element) {
          element.addEventListener('click', function(e) {
              if (!confirm(this.dataset.confirm)) {
                  e.preventDefault();
              }
          });
      });
  </script>
</body>
</html>
