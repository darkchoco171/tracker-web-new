	<script src="/Assets/js/jquery-3.7.0.min.js"></script>
	<script src="/Assets/js/bootstrap.min.js"></script>
	<script src="/Assets/js/chart.min.js"></script>
	<script src="/Assets/js/chart-data.js"></script>
	<script src="/Assets/js/easypiechart.js"></script>
	<script src="/Assets/js/easypiechart-data.js"></script>
	<script src="/Assets/js/bootstrap-datepicker.js"></script>
	<script src="/Assets/js/bootstrap-table.js"></script>
	<script src="/Assets/js/datatables.min.js"></script>
	<script src="/Assets/js/sweetalert2.all.min.js"></script>
	<script>
		$(window).on('resize', function () {
		  if ($(window).width() > 768) $('#sidebar-collapse').collapse('show')
		})
		$(window).on('resize', function () {
		  if ($(window).width() <= 767) $('#sidebar-collapse').collapse('hide')
		})

		// SweetAlert2 for confirmations
		function confirmDelete(url, message = 'Are you sure you want to delete this item?') {
			Swal.fire({
				title: 'Confirm Delete',
				text: message,
				icon: 'warning',
				showCancelButton: true,
				confirmButtonColor: '#d33',
				cancelButtonColor: '#3085d6',
				confirmButtonText: 'Yes, delete it!'
			}).then((result) => {
				if (result.isConfirmed) {
					window.location.href = url;
				}
			});
		}

		// Show flash messages
		<?php if(session()->getFlashdata('success')): ?>
			Swal.fire({
				icon: 'success',
				title: 'Success!',
				text: '<?= addslashes(session()->getFlashdata('success')) ?>',
				timer: 3000,
				showConfirmButton: false
			});
		<?php endif; ?>

		<?php if(session()->getFlashdata('error')): ?>
			Swal.fire({
				icon: 'error',
				title: 'Error!',
				text: '<?= addslashes(session()->getFlashdata('error')) ?>'
			});
		<?php endif; ?>

		// Initialize tooltips
		$(function () {
			$('[data-toggle="tooltip"]').tooltip();
		});

		// Initialize popovers
		$(function () {
			$('[data-toggle="popover"]').popover();
		});
	</script>	
	<img src="/logo-fokusin.ico" alt="Fokusin" style="position:fixed;bottom:16px;right:16px;width:32px;height:32px;z-index:9999;box-shadow:0 2px 8px rgba(0,0,0,0.08);border-radius:8px;">
</body>
</html>