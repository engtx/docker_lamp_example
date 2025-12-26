$(document).ready(function() {
    // Wire up MySQL connection test
    $('#test-mysql-conn').on('click', function(e) {
        e.preventDefault();
        var host = $('#mysql-host').val();
        var port = $('#mysql-port').val();
        var user = $('#mysql-user').val();
        var pass = $('#mysql-pass').val();

        if (!host) {
            $('#mysql-test-result').text('Please enter a host.');
            return;
        }

        $('#mysql-test-result').text('Testing...');

        $.ajax({
            url: './php/test_mysql_connection.php',
            method: 'POST',
            dataType: 'json',
            data: { host: host, port: port, user: user, pass: pass },
            success: function(resp) {
                if (resp && resp.success) {
                    $('#mysql-test-result').text('Connection successful: ' + (resp.msg || 'OK'));
                } else {
                    var msg = (resp && resp.error) ? resp.error : 'Unknown error';
                    $('#mysql-test-result').text('Connection failed: ' + msg);
                }
            },
            error: function(xhr, status, err) {
                var txt = 'AJAX error: ' + status + (err ? (" - " + err) : '');
                $('#mysql-test-result').text(txt);
            }
        });
    });

});
   