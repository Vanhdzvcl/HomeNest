document.addEventListener("DOMContentLoaded", function () {

    // =========================
    // CART
    // =========================

    let cartCount = 0;

    const cartButtons =
        document.querySelectorAll(".add-cart");

    const cartCountElement =
        document.querySelector(".cart-count");


    cartButtons.forEach(function (button) {

        button.addEventListener("click", function () {

            cartCount++;

            cartCountElement.textContent =
                cartCount;

            alert(
                "Đã thêm sản phẩm vào giỏ hàng!"
            );

        });

    });


    // =========================
    // WISHLIST
    // =========================

    const wishlistButtons =
        document.querySelectorAll(".wishlist");


    wishlistButtons.forEach(function (button) {

        button.addEventListener("click", function () {

            const icon =
                button.querySelector("i");

            if (
                icon.classList.contains(
                    "fa-regular"
                )
            ) {

                icon.classList.remove(
                    "fa-regular"
                );

                icon.classList.add(
                    "fa-solid"
                );

            } else {

                icon.classList.remove(
                    "fa-solid"
                );

                icon.classList.add(
                    "fa-regular"
                );

            }

        });

    });

});