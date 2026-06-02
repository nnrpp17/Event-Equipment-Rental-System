<?php
session_start();
include 'inc/db.php';
?>
<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>ตะกร้าของฉัน | EventRent</title>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-blue-50 to-indigo-100 min-h-screen flex items-center justify-center">

<div class="w-full max-w-2xl p-6 bg-white rounded-lg shadow-2xl">
  <div class="flex justify-between items-center border-b pb-4 mb-4">
    <h2 class="text-2xl font-semibold text-gray-800">🛒 ตะกร้าของฉัน</h2>
    <a href="products.php" class="text-gray-500 hover:text-gray-700 text-xl font-bold">✕</a>
  </div>

  <div id="cart-items"></div>

  <div class="flex justify-end space-x-4 mt-4">
    <a href="products.php" class="bg-gray-200 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-300">เลือกสินค้าเพิ่ม</a>
    <a href="checkout.php" class="bg-green-600 text-white px-6 py-2 rounded-lg hover:bg-green-700">ดำเนินการชำระเงิน</a>
  </div>
</div>

<script>
function loadCart(){
  $.getJSON("update_cart.php?fetch=1",function(res){
    let html = '';
    if(res.cart.length===0){
      html = '<p class="text-center text-gray-500 py-10">ยังไม่มีสินค้าในตะกร้า</p>';
    } else {
      res.cart.forEach(item=>{
        html += `
        <div class="flex items-center justify-between border-b pb-4 mb-4" data-id="${item.id}">
          <div class="flex items-center space-x-4">
            <img src="images/${item.image}" class="w-16 h-16 object-cover rounded-lg" alt="">
            <div>
              <h3 class="font-semibold text-gray-800">${item.name}</h3>
              <p class="text-gray-600 text-sm">฿${item.price.toFixed(2)}/วัน</p>
            </div>
          </div>
          <div class="text-right space-y-1">
            <div class="flex items-center justify-end space-x-1">
              <button class="decrease px-2 py-1 bg-gray-200 rounded">-</button>
              <span class="qty w-6 text-center">${item.qty}</span>
              <button class="increase px-2 py-1 bg-gray-200 rounded">+</button>
            </div>
            <p class="font-bold text-indigo-600">฿${item.subtotal.toFixed(2)}</p>
            <button class="remove text-red-500 text-sm hover:underline">ลบสินค้า</button>
          </div>
        </div>`;
      });
      html += `<div class="border-t pt-4 flex justify-between items-center mb-6">
        <span class="text-lg font-semibold">รวมทั้งหมด:</span>
        <span class="text-2xl font-bold text-indigo-600">${res.total.toFixed(2)}</span>
      </div>`;
    }
    $("#cart-items").html(html);
    $("#cart-count").text(res.count);
  });
}

$(document).ready(function(){
  loadCart();

  $(document).on("click",".increase,.decrease",function(){
    let parent=$(this).closest('[data-id]');
    let id=parent.data('id');
    let qty=parseInt(parent.find(".qty").text());
    qty=$(this).hasClass("increase")?qty+1:Math.max(1,qty-1);
    $.post("update_cart.php",{update_id:id,qty:qty},function(res){ if(res.success) loadCart(); },"json");
  });

  $(document).on("click",".remove",function(){
    let parent=$(this).closest('[data-id]');
    let id=parent.data('id');
    $.post("update_cart.php",{remove_id:id},function(res){ if(res.success) loadCart(); },"json");
  });
});
</script>

</body>
</html>
