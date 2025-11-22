<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('title', 'My Laravel App')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@yaireo/tagify/dist/tagify.css">
</head>
<body class="bg-light">

    @yield('content')


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@yaireo/tagify"></script>


    <script>
        $(document).ready(function() {
            $('#usersTable').DataTable({
                responsive: true,
                pageLength: 10,
                ordering: true,
                columnDefs: [
                    { orderable: false, targets: 5 } // Action column not sortable
                ]
            });
        });
    </script>

 {{-- Tags  --}}
    {{-- <script>
        document.addEventListener("DOMContentLoaded", function () {
            var input = document.querySelector('#tags');
            new Tagify(input, {
                whitelist: @json($tags->pluck('name')), // existing tags list from DB
                dropdown: {
                    enabled: 1,   // show suggestions after 1 character
                    maxItems: 10,
                    classname: "tags-look",
                    fuzzySearch: true,
                    position: "all",
                    highlightFirst: true
                }
            });
        });
    </script> --}}

</body>
</html>
