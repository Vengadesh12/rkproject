 <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
    <!-- Select2 -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.6-rc.0/js/select2.min.js"></script>
    <script>
    // Initialize all dropdowns with the 'driver-dropdown' class using Select2
    $(".driver-dropdown").select2({
        placeholder: "Select",
        allowClear: true
    });
</script>
    <script>
    
       $("#product").select2({
            placeholder: "Select",
            allowClear: true,
            dropdownParent: $('#add_items') // ðŸ‘ˆ replace with your modal ID
        });

    
      $("#single").select2({
          placeholder: "Select",
          allowClear: true
      });
      
      $("#client").select2({
          placeholder: "Select",
          allowClear: true
      });
      
       $("#driver1").select2({
          placeholder: "Select",
          allowClear: true
      });
      
       $("#driver2").select2({
          placeholder: "Select",
          allowClear: true
      });
       $("#cleaner1").select2({
          placeholder: "Select",
          allowClear: true
      });
      
       $("#expensesmaster").select2({
          placeholder: "Select",
          allowClear: true
      });
      
       $("#fsmaster").select2({
          placeholder: "Select",
          allowClear: true
      });
      
      $("#cleaner2").select2({
          placeholder: "Select a programming language",
          allowClear: true
      });
      
       $("#clientss").select2({
          placeholder: "Select a programming language",
          allowClear: true
      });
    </script>



<script src="assets/js/pwa.js"></script>

<!-- LOAD FILES AT PAGE END FOR FASTER LOADING -->

<!-- CORE JS FRAMEWORK - START -->
<script src="modules/jquery/jquery-2.2.4.min.js"></script>
<script src="modules/materialize/materialize.js"></script>
<script src="modules/perfect-scrollbar/perfect-scrollbar.min.js"></script>
<script src="assets/js/variables.js"></script>
<!-- CORE JS FRAMEWORK - END -->


<!-- OTHER SCRIPTS INCLUDED ON THIS PAGE - START -->
<script src="assets/js/common.js"></script><!-- OTHER SCRIPTS INCLUDED ON THIS PAGE - END -->


<!-- CORE TEMPLATE JS - START -->
<script src="modules/app/init.js"></script>
<script src="modules/app/settings.js"></script>

<script src="modules/app/scripts.js"></script>

<!-- END CORE TEMPLATE JS - END -->


<script src="assets/js/preloader.js"></script>
</body>

</html>