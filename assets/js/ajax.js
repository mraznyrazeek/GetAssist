$(document).ready(function(){

	$(document).on('click','#confirm',function(){

		$.ajax({
			url: "data.php",
			method: "POST",
			data:{"Status":"status"},
			cache: false,

			success: function(updateStatus) {
				
			}
		})
	})

})