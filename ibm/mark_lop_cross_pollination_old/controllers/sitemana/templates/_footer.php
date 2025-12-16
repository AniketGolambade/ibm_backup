<br />
<?php
echo __('Powered by:');
?> <a href="http://stepinsolutions.in/">Stepin Solutions </a>
<script src="<?php echo getconfig('siteUrl') . '/js/jquery-3.1.1.min.js' ?>"></script>
<script src="<?php echo getconfig('siteUrl') . '/js/popper.min.js' ?>"></script>
<script src="<?php echo getconfig('siteUrl') . '/js/bootstrap.js' ?>"></script>
<script src="<?php echo getconfig('siteUrl') . '/js/plugins/metisMenu/jquery.metisMenu.js' ?>"></script>
<script src="<?php echo getconfig('siteUrl') . '/js/plugins/slimscroll/jquery.slimscroll.min.js' ?>"></script>
<script src="<?php echo getconfig('siteUrl') . '/js/plugins/footable/footable.all.min.js' ?>"></script>
<script src="<?php echo getconfig('siteUrl') . '/js/inspinia.js' ?>"></script>
<script src="<?php echo getconfig('siteUrl') . '/js/plugins/pace/pace.min.js' ?>"></script>
<script src="<?php echo getconfig('siteUrl') . '/js/plugins/iCheck/icheck.min.js' ?>"></script>
<script src="<?php echo getconfig('siteUrl') . '/js/plugins/jasny/jasny-bootstrap.min.js' ?>"></script>
<script src="<?php echo getconfig('siteUrl') . '/js/plugins/dropzone/dropzone.js' ?>"></script>
<script src="<?php echo getconfig('siteUrl') . '/js/plugins/codemirror/codemirror.js' ?>"></script>
<script src="<?php echo getconfig('siteUrl') . '/js/plugins/codemirror/mode/xml/xml.js' ?>"></script>
<script src="<?php echo getconfig('siteUrl') . '/js/plugins/select2/select2.full.min.js' ?>"></script>

<!-- Page-Level Scripts -->
<script>
    $(document).ready(function() {

        $('.footable').footable();
        $('.footable2').footable();
        //
        $('.js-example-basic-multiple').select2({
            allowClear: true
        });
    });
</script>
<script>
    $(document).ready(function() {
        $('.i-checks').iCheck({
            checkboxClass: 'icheckbox_square-green',
            radioClass: 'iradio_square-green',
        });
    });
</script>

<script>
    $(document).ready(function() {
        function updateElements($checkbox) 
        {
            var isChecked = $checkbox.prop('checked');
            var $parentTd = $checkbox.closest('td');
            var $input = $parentTd.next().find('.dailycap');
            var $button = $parentTd.next().find('.btn');

            if (isChecked) 
            {
                $input.prop('disabled', false);
                $button.show(); // Show the button
            } 
            else 
            {
                $input.prop('disabled', true);
                $button.hide(); // Hide the button
            }
        }

        $('.toggle-list').each(function() {
            var $checkbox = $(this);
            // var isChecked = localStorage.getItem('checkboxState_' + $checkbox.data('list-id')) === 'true';
            // $checkbox.prop('checked', isChecked);
            updateElements($checkbox);
        });

        $('.toggle-list').change(function() {
            var $checkbox = $(this);
            updateElements($checkbox);
            // localStorage.setItem('checkboxState_' + $checkbox.data('list-id'), $checkbox.prop('checked'));
        });

        $('.toggle-list').on('change', function() {
            var listId = $(this).data('list-id');
            var isActive = $(this).prop('checked') ? 1 : 0;

            var confirmation = confirm('Do you want to change list status?');

            if (confirmation) {
                $.ajax({
                    url: '<?php echo getconfig('siteUrl') . '/Dashboard/updatelists'; ?>',
                    type: 'POST',
                    data: {
                        listId: listId,
                        isActive: isActive
                    },
                    dataType: 'json',
                    success: function(response) {
                        console.log(response);

                        // Check if the operation was successful
                        if (response.success) {
                            alert(response.message); // Display a success message
                            // Optionally, update the UI or show a message based on the response
                        } else {
                            alert('Operation failed: ' + response.message);
                            // Handle the failure, show an error message, etc.
                        }
                    },
                    error: function(error) {
                        console.error('Error:', error);
                    }
                });
            } else {
                $(this).prop('checked', !isActive);
            }
        });

        // $(".listBtn").click(function(event) {
        $(document).on('click','.listBtn',function(event){

        // })
            event.preventDefault(); // Prevent the default form submission
            var $td = $(this).closest('td'); // Find the closest parent td element
            var dailycap = $td.find(".dailycap").val(); // Find the input within this td
            var listId = $(this).data('list-id');
            
            if (dailycap.trim() === '') 
            {
                var shouldConfirm = confirm('The daily cap is empty. Do you want to set default daily cap to 0?');
                if (!shouldConfirm) 
                {
                    return;
                }
            }

            $.ajax({
                url: '<?php echo getconfig('siteUrl') . '/Dashboard/updatedailycap'; ?>',
                type: 'POST',
                data: {
                    listId: listId,
                    dailycap: dailycap
                },
                dataType: 'json',
                success: function(response) {
                    if (response.success) 
                    {
                        alert(response.message);
                    } 
                    else 
                    {
                        alert('Operation failed: ' + response.message);
                    }
                },
                error: function(error) {
                    console.error('Error:', error);
                }
            });
        }); 
    });
</script>



</body>

</html>