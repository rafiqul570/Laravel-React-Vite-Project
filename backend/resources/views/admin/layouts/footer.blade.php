   <!-- ########## START: JAVASCRIPT FILES ########## -->

    <!-- ১. কোর লাইব্রেরি - jQuery সবার আগে এবং শুধুমাত্র একবার -->
    <script src="{{ asset('backend/lib/jquery/jquery.js') }}"></script>
    <script src="{{ asset('backend/lib/popper.js/popper.js') }}"></script> {{-- আপনার ফোল্ডারে popper.js বা popperjs থাকতে পারে, চেক করুন --}}
    <script src="{{ asset('backend/lib/bootstrap/bootstrap.js') }}"></script>
    <script src="{{ asset('backend/lib/perfect-scrollbar/js/perfect-scrollbar.jquery.js') }}"></script>
    
    <!-- ২. অন্যান্য প্লাগইন -->
    <script src="{{ asset('backend/lib/highlightjs/highlight.pack.js') }}"></script>
    <script src="{{ asset('backend/lib/datatables/jquery.dataTables.js') }}"></script>
    <script src="{{ asset('backend/lib/datatables-responsive/dataTables.responsive.js') }}"></script>
    <script src="{{ asset('backend/lib/select2/js/select2.min.js') }}"></script>
    <script src="{{ asset('backend/lib/rickshaw/rickshaw.min.js') }}"></script> {{-- এই ফাইলের জন্য d3.js প্রয়োজন হতে পারে, যা আগে লোড করতে হবে --}}
    <script src="{{ asset('backend/lib/medium-editor/medium-editor.js') }}"></script>
    
    <!-- Summernote (শুধুমাত্র একবার লোড করুন) -->
    <script src="{{ asset('backend/lib/summernote/summernote-bs4.min.js') }}"></script>

    <!-- ৩. টেমপ্লেটের প্রধান জাভাস্ক্রিপ্ট -->
    <script src="{{ asset('backend/js/starlight.js') }}"></script>
    <script src="{{ asset('backend/js/ResizeSensor.js') }}"></script>
    <script src="{{ asset('backend/js/dashboard.js') }}"></script>
    <script src="{{ asset('backend/js/main.js') }}"></script>

    <!-- ৪. আপনার কাস্টম স্ক্রিপ্ট (সবার শেষে) -->

    <!-- Alert settimeout(Javascript) -->
    <script>
      // নিশ্চিত করুন যে alert নামে একটি এলিমেন্ট আছে
      const alertBox = document.getElementById("alert");
      if (alertBox) {
        function alertclose(){
          alertBox.remove();
        }
        setTimeout(alertclose, 3000); // সময় ৩ সেকেন্ড করা হলো
      }
    </script>

    <!-- ইনিশিয়ালাইজেশন স্ক্রিপ্টগুলো jQuery লোড হওয়ার পরে চালাতে হবে -->
    <script>
      $(function(){
        'use strict';

        // Datatable
        $('#datatable1').DataTable({
           responsive: true,
           language: {
           searchPlaceholder: 'Search...',
           sSearch: '',
           lengthMenu: '_MENU_',
        }
        });

        // Summernote
        $('#description').summernote({
          placeholder: 'Enter product description...',
          tabsize: 2,
          height: 200
        });

        // Select2 (উদাহরণ)
        // $('.select2').select2();

      });
    </script>
    <!-- ########## END: JAVASCRIPT FILES ########## -->

  </body>
</html>