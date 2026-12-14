
    <!-- Optional JavaScript; choose one of the two! -->

    <!-- Option 1: Bootstrap Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>

    <!--asset plugin datatables-->
    <script src="https://code.jquery.com/jquery-3.5.1.js"></script>
    <script src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.12.1/js/dataTables.bootstrap5.min.js"></script>

    <!-- Font Awesome -->
    <script defer src="https://use.fontawesome.com/releases/v5.15.4/js/all.js"
    integrity="sha384-r0A1Pnstxn0BLzCLMcre8ybwbTmemjzdNLILg807z1LUkLXozs4DHonlDtnE7fpc"
    crossorigin="anonymous"></script>


    <!-- Load CKEditor -->
    <script src="https://cdn.ckeditor.com/4.19.0/full/ckeditor.js"></script>

    <script>
        CKEDITOR.replace('alamat', {
            filebrowserBrowseUrl: '/crud-php/assets/ckfinder_php_3.5.3/ckfinder/ckfinder.html',

            filebrowserUploadUrl: '/crud-php/assets/ckfinder_php_3.5.3/ckfinder/core/connector/php/connector.php?command=QuickUpload&type=Files',

            height: '400px'
        });
    </script>

    
    <script>
        $(document).ready(function() {
            $('#example').DataTable();
        });
    </script>
  </body>
</html>
