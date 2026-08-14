$(document).ready(function () {

    const csrfToken = $('meta[name="csrf-token"]').attr('content');

    $(document).on("click", ".btn-add-cart", function () {
        const btn = $(this);
        const productId = btn.data("id");

        $.ajax({
            url: "cart_action.php",
            method: "POST",
            data: { action: "add", product_id: productId, quantidade: 1, csrf_token: csrfToken },
            dataType: "json",
            success: function (response) {
                if (response.success) {
                    $("#cart-count").text(response.cartCount);
                    btn.text("Adicionado!").removeClass("btn-primary").addClass("btn-success");
                    setTimeout(function () {
                        btn.text("Adicionar ao carrinho").removeClass("btn-success").addClass("btn-primary");
                    }, 1200);
                } else {
                    alert(response.message);
                }
            },
            error: function () {
                alert("Ocorreu um erro ao adicionar o produto ao carrinho.");
            }
        });
    });

    $(document).on("change", ".cart-qty-input", function () {
        const input = $(this);
        const productId = input.data("id");
        const quantidade = parseInt(input.val());

        if (quantidade < 1) {
            input.val(1);
            return;
        }

        $.ajax({
            url: "cart_action.php",
            method: "POST",
            data: { action: "update", product_id: productId, quantidade: quantidade, csrf_token: csrfToken },
            dataType: "json",
            success: function (response) {
                if (response.success) {
                    $("#subtotal-" + productId).text(response.subtotal);
                    $("#cart-total").text(response.cartTotal);
                    $("#cart-count").text(response.cartCount);
                } else {
                    alert(response.message);
                }
            }
        });
    });

    $(document).on("click", ".btn-remove-cart", function () {
        const row = $(this).closest("tr");
        const productId = $(this).data("id");

        if (!confirm("Remover este produto do carrinho?")) return;

        $.ajax({
            url: "cart_action.php",
            method: "POST",
            data: { action: "remove", product_id: productId, csrf_token: csrfToken },
            dataType: "json",
            success: function (response) {
                if (response.success) {
                    row.fadeOut(300, function () {
                        row.remove();
                        if (response.cartCount === 0) {
                            location.reload();
                        }
                    });
                    $("#cart-total").text(response.cartTotal);
                    $("#cart-count").text(response.cartCount);
                }
            }
        });
    });

});
