(function () {
    $(document).ready(function () {
        $('#terminais-table').DataTable(
            {
                dom       : 'rt<"dataTables_footer"ip>',
                columnDefs: [
                    {
                        // Target the actions column
                        targets: 4,
                        responsivePriority: 1,
                        filterable: false,
                        sortable: false
                    }, 
                ],
                "ordering": false,
                initComplete  : function () {
                    var api = this.api(),
                        searchBox = $('#terminais-search-input');

                    // Bind an external input as a table wide search box
                    if ( searchBox.length > 0 )
                    {
                        searchBox.on('keyup', function (event) {
                            api.search(event.target.value).draw();
                        });
                    }
                },
                lengthMenu    : [10, 20, 30, 50, 100],
                pageLength    : 10,
                scrollY       : 'auto',
                scrollX       : false,
                responsive    : true,
                autoWidth     : false,
                scrollCollapse: true
            }
        );

    });
})();