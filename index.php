<?php 
ob_start();
ob_clean();
session_start();
include("koneksi.php");
?>
<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>SeoDash Free Bootstrap Admin Template by Adminmart</title>
  <?php include 'inc/header.php'?>
</head>

<body>
  <!--  Body Wrapper -->
  <div class="page-wrapper" id="main-wrapper" data-layout="vertical" data-navbarbg="skin6" data-sidebartype="full"
    data-sidebar-position="fixed" data-header-position="fixed">
    <!-- Sidebar Start -->
  <?php include 'inc/sidebar.php' ?>
    <!--  Sidebar End -->
    <!--  Main wrapper -->
    <div class="body-wrapper">
      <!--  Header Start -->
    <?php include 'inc/navbar.php'?>
      <!--  Header End -->
      <div class="container-fluid">
	  <?php if (isset($_GET['pg'])) {
                if (file_exists('content/' . $_GET['pg'] . '.php')) {
                    include 'content/' . $_GET['pg'] . '.php';
                }
            } else {
                include 'content/dashboard.php';
            }
            ?>
      </div>
   
        
      </div>
    </div>
  </div>
  <!-- file script -->
   <?php include 'inc/js.php'?>
   <!-- <script>
      document.addEventListener('DOMContentLoaded', function() {
				const button = document.getElementById('counterBtn');
				const tbody = document.getElementById('tbody');
					// let no = 0;

					// Input jumlah dibayar dan kembalian
					// const jumlahDibayarInput = document.getElementById('jumlah_dibayar');
					// const kembalianInput = document.getElementById('kembalian');

				button.addEventListener('click', function() {
						// no++;

						// Membuat baris baru dengan kolom untuk Nama Paket, Harga, Qty, dan Subtotal
					let newRow = "<tr>";
					newRow += "<td>" + "edwar" + "</td>";
					newRow += "<td>" + "JATNER" + "</td>";
					newRow += "<td>" + "21th" + "</td>";
						// newRow += "<td><select class='form-control paket-select' name='id_paket[]' required>";
						// newRow += "<option value=''>--Pilih Paket--</option>";
						// newRow += ``; // Menggunakan PHP untuk opsi paket
						// newRow += "</select></td>";

						// Kolom Harga (readonly) dan Qty (editable)
						// newRow += "<td><input type='number' name='harga[]' class='form-control harga-input' readonly></td>";
						// newRow += "<td><input type='number' name='qty[]' class='form-control qty-input' min='1' value='1'></td>";
						// newRow += "<td><input type='number' name='sub_total[]' class='form-control sub-total' readonly></td>";
					newRow += "</tr>";

					tbody.insertAdjacentHTML('beforeend', newRow);

						// Ambil elemen select, harga, qty, dan subtotal pada baris baru
						// const paketSelect = tbody.querySelector("tr:last-child .paket-select");
						// const hargaInput = tbody.querySelector("tr:last-child .harga-input");
						// const qtyInput = tbody.querySelector("tr:last-child .qty-input");
						// const subTotalInput = tbody.querySelector("tr:last-child .sub-total");

						// // Fungsi untuk menghitung subtotal berdasarkan harga dan qty
						// function updateSubtotal() {
						// 	const harga = parseFloat(hargaInput.value) || 0;
						// 	const qty = parseInt(qtyInput.value) || 0;
						// 	subTotalInput.value = harga * qty;
						// 	updateTotal(); // Update total setelah subtotal dihitung
						// }

						// // Event listener saat paket dipilih, untuk mengisi kolom harga
						// paketSelect.addEventListener('change', function() {
						// 	const selectedOption = paketSelect.options[paketSelect.selectedIndex];
						// 	const harga = selectedOption.getAttribute('data-harga');
						// 	hargaInput.value = harga ? harga : ""; // Setel harga ke kolom harga
						// 	updateSubtotal(); // Perbarui subtotal
						// });

						// Event listener saat qty berubah
					// 	qtyInput.addEventListener('input', function() {
					// 		updateSubtotal(); // Perbarui subtotal
					// 	});
				});

					// Fungsi untuk menghitung total dan kembalian
					// function updateTotal() {
					// 	let total = 0;
					// 	const subTotalInputs = document.querySelectorAll('.sub-total');
					// 	subTotalInputs.forEach(function(input) {
					// 		total += parseFloat(input.value) || 0;
					// 	});

						// Menampilkan total pada field yang sesuai
						// const totalHargaInput = document.getElementById('total_harga');
						// if (totalHargaInput) {
						// 	totalHargaInput.value = total;
						// }

						// Menghitung kembalian
					// 	if (jumlahDibayarInput.value) {
					// 		const jumlahDibayar = parseFloat(jumlahDibayarInput.value);
					// 		const kembalian = jumlahDibayar - total;
					// 		kembalianInput.value = kembalian >= 0 ? kembalian : 0; // Pastikan kembalian tidak negatif
					// 	}
					// }

					// Event listener untuk jumlah dibayar
					// jumlahDibayarInput.addEventListener('input', function() {
					// 	updateTotal(); // Perbarui total dan kembalian saat jumlah dibayar diubah
					// });
			});
    </script> -->



    <script>
        let counter = 1
        $('.add-row').click(function(e) {
            let nama_paket = $('#id_service').find('option:selected').text(),
                id_paket = $('#id_service').val(),
                harga = $('#id_service').find('option:selected').data('price'),
                qty = $('.qty').val(),
                subtotal = parseInt(harga) * parseInt(qty);

            e.preventDefault()
            let newRow = `<tr>
                                <td>${counter}</td>
                                <td>${nama_paket}<input type="hidden" name="id_service[]" class="form-control" placeholder="Nama Paket" value="${id_paket}" /></td>
                                <td>${qty}<input type="hidden" name="qty[]" class="form-control qty" placeholder="Qty" value="${qty}" /></td>
                                <td>${harga}<input type="hidden" name="harga[]" class="form-control harga" placeholder="Harga" value="${harga}" /></td>
                                <td>${subtotal}<input type="hidden" name="subtotal[]" class="form-control subtotal" placeholder="Subtotal" value="${subtotal}" readonly /></td>
                              </tr>`

            $('.tbody-parent').append(newRow);
            counter++;

            let total = 0
            $('.subtotal').each(function() {
                let totalHarga = parseFloat($(this).val()) || 0
                total += totalHarga
            })
            $('.total-harga').val(total)
            $('#id_paket').val("")

            $('body').on('input', 'input[name="order_pay"]', function() {
                let total = parseFloat($('.total-harga').val()) || 0;
                let payment = parseFloat($(this).val()) || 0;
                let change = payment - total;
                $('input[name="order_change"]').val(change >= 0 ? change : 0);
            });
        })
    </script>

</body>

</html>