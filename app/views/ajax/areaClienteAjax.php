<script>

$('.miproye').click(function (event) {

var id = $(this).attr('id');

url = '/miproyecto/' + id + '/';
$(location).attr('href', url);
});

</script>