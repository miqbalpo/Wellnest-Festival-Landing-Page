function initBoothJS() {
    const COLORS = {
        silver: "#5D6460",
        gold: "#B0933E",
        diamond: "#158F8B",
        "diamond-custom": "#EC7FA9",
        platinum: "#5C7A94",
        umkm: "#FF7D78",
    };

    function chooseColor(id) {
        return Object.keys(COLORS)
            .sort((a, b) => b.length - a.length)
            .find((key) => id.includes(`${key}-`))
            ? COLORS[id.split("-")[0]] || null
            : null;
    }

    function resetColorBooth(exceptIds = []) {
        document.querySelectorAll("rect").forEach((rect) => {
            if (!exceptIds.includes(rect.id)) {
                rect.style.fill = "#FFFFFF";
            }
        });
    }

    function addCartItem(booth) {
        const assetUrl = document.querySelector(
            'meta[name="asset-url"]'
        ).content;
        const trashIcon = `${assetUrl}icons/trash.png`;
        const cartItem = `
            <div id="cart-item-${
                booth.id
            }" class="d-flex booth-selected-container-card">
                <div class="booth-left" style="background-color: ${chooseColor(
                    booth.name
                )}; width: 30px;"></div>
                <div class="booth-right">
                    <h3 class="booth-title mb-2">
                        <p id="booth-in-cart-name-${booth.id}">${booth.name}</p>
                        <img src="${trashIcon}" alt="Delete" class="delete-booth-in-cart" data-booth-id="${
            booth.id
        }" onClick="showModalDeleteBoothInCart(${booth.id})">
                    </h3>
                        <div id="alert-${
                            booth.id
                        }" class="alert alert-warning alert-dismissible fade show d-none" role="alert">
                                    <p>
                                        <strong>Are you sure</strong> to delete this item from cart?
                                    </p>
                                    <div class="d-flex mt-3 gap-3">
                                        <button type="button" class="btn btn-outline-danger" onclick="deleteBoothInCart(${
                                            booth.id
                                        })">Delete</button>
                                        <button type="button" class="btn btn-outline-secondary"
                                            onclick="hideAlert( ${
                                                booth.id
                                            })">Cancel</button>
                                    </div>
                        </div>
                    <div class="booth-facilities mb-1">
                        <h5>Facilities</h5>
                        <ul>
                            <li><i class="bi bi-check"></i>${
                                booth.description
                            }</li>
                        </ul>
                    </div>
                    <p id="booth-in-cart-price-${booth.id}">${formatRupiah(
            booth.price
        )}</p>
                </div>
            </div>`;

        $("#cart-container").append(cartItem);
    }

    $("#checkout-button").click(() => {
        document.getElementById("checkout-button").style.display = "none";
        document.getElementById("checkout-loading").style.display = "block";
        $.ajax({
            url: route("booth.checkout-process"),
            type: "POST",
            headers: {
                "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
            },
            success: function (result) {
                document.getElementById("checkout-loading").style.display =
                    "none";
                createDismissableAlert(
                    "success",
                    "Checkout Success!",
                    "#checkout-alerts-container"
                );
                setTimeout(function () {
                    location = "/dashboard/order?orderPage=unpaid";
                }, 2000);
            },
            error: function (error) {
                document.getElementById("checkout-loading").style.display =
                    "none";
                document.getElementById("checkout-button").style.display =
                    "block";
                if (error.responseJSON.reason == "booked") {
                    booths = error.responseJSON.data.booths;
                    booths.forEach((booth) => {
                        document.getElementById(
                            `booth-in-cart-name-${booth.booth.id}`
                        ).style.textDecoration = "line-through";
                        document.getElementById(
                            `booth-in-cart-price-${booth.booth.id}`
                        ).style.textDecoration = "line-through";
                        createDismissableAlert(
                            "danger",
                            `${capitalizeWords(
                                booth.booth.name
                            )} is now unavailable , please choose other booth!`,
                            "#checkout-alerts-container",
                            3
                        );
                    });
                    initBooths();
                } else if (error.responseJSON.reason == "empty") {
                    createDismissableAlert(
                        "danger",
                        `Cart is Empty!`,
                        "#checkout-alerts-container",
                        3
                    );
                } else if (
                    error.responseJSON.reason == "phone_number_not_found"
                ) {
                    createDismissableAlert(
                        "danger",
                        `A phone number is required, Please complete it on the 'Profile' page`,
                        "#checkout-alerts-container",
                        3
                    );
                } else {
                    createDismissableAlert(
                        "danger",
                        `Failed to checkout, please try again later`,
                        "#checkout-alerts-container",
                        3
                    );
                }
            },
        });
    });

    document.querySelectorAll("rect").forEach((rect) => {
        rect.addEventListener("click", () => {
            rect.style.fill = chooseColor(rect.id);
            // Reset choice pointer on svg
            const selectedBooth = JSON.parse(
                localStorage.getItem("selectedBooths")
            );
            if (selectedBooth) {
                document.getElementById(selectedBooth).style.fill = "#fff";
            }

            // Shimmer effect
            document.getElementById(
                "booth-in-choice-name"
            ).innerHTML = `<i style="font-size:15px; color:grey">..loading</i>`;
            document.getElementById(
                "booth-in-choice-price"
            ).innerHTML = `<i style="font-size:15px; color:grey">..loading</i>`;
            document.getElementById(
                "booth-in-choice-description"
            ).innerHTML = `<i style="font-size:15px; color:grey">..loading</i>`;

            $.ajax({
                url: route("booth.get-booth-details", { id: rect.id }),
                type: "GET",
                success: function (result) {
                    if (result.success) {
                        const { name, price, description } = result.data.booth;
                        document.getElementById(
                            "booth-in-choice-name"
                        ).innerText = name;
                        document.getElementById(
                            "booth-in-choice-description"
                        ).innerText = description;
                        document.getElementById(
                            "booth-in-choice-price"
                        ).innerText = formatRupiah(price);
                        document.getElementById(
                            "booth-in-choice-color"
                        ).style.backgroundColor = chooseColor(name);
                        document.getElementById(
                            "booth-selected-empty"
                        ).style.display = "none";
                        document.getElementById(
                            "booth-selected"
                        ).style.display = "";
                        localStorage.setItem(
                            "selectedBooths",
                            JSON.stringify(rect.id)
                        );
                    }
                },
                error: function (error) {
                    rect.style.fill = "#fff";
                    if (selectedBooth) {
                        document.getElementById(selectedBooth).style.fill =
                            chooseColor(selectedBooth);
                    }
                    createDismissableAlert(
                        "danger",
                        `Failed to select booth, please try again`,
                        "#booth-selected-alerts-container",
                        3
                    );
                },
            });
        });
    });

    $("#booth-add-to-cart-button").click(() => {
        const selectedBooths = JSON.parse(
            localStorage.getItem("selectedBooths")
        );
        document.getElementById("booth-add-to-cart-button").style.display =
            "none";
        document.getElementById("booth-add-to-cart-loading").style.display =
            "block";
        $.ajax({
            url: route("booth.add-to-cart", { id: selectedBooths }),
            type: "GET",
            success: function (result) {
                if (result.success) {
                    document.getElementById(
                        "booth-selected-empty"
                    ).style.display = "block";
                    document.getElementById("booth-selected").style.display =
                        "none";
                    addCartItem(result.data.booth);
                    localStorage.removeItem("selectedBooths");
                    createDismissableAlert(
                        "success",
                        "Booth added to cart",
                        "#booth-selected-alerts-container",
                        3
                    );

                    var currentCheckoutPrice = parseRupiah(
                        document.getElementById("checkout-price").innerText
                    );

                    var checkoutPrice =
                        currentCheckoutPrice +
                        parseFloat(result.data.booth.price);

                    document.getElementById("checkout-price").innerText =
                        formatRupiah(checkoutPrice);
                    document.getElementById(
                        "booth-add-to-cart-button"
                    ).style.display = "block";
                    document.getElementById(
                        "booth-add-to-cart-loading"
                    ).style.display = "none";
                }
            },
            error: function (error) {
                createDismissableAlert(
                    "danger",
                    "Failed to add booth to cart",
                    "#booth-selected-alerts-container",
                    3
                );
                document.getElementById(
                    "booth-add-to-cart-button"
                ).style.display = "block";
                document.getElementById(
                    "booth-add-to-cart-loading"
                ).style.display = "none";
            },
        });
    });

    function initBoothInCart() {
        $.ajax({
            url: route("booth.get-cart"),
            type: "GET",
            success: function (result) {
                if (result.success) {
                    const booths = result.data.cart.booths;
                    var checkoutPrice = 0.0;

                    booths.forEach((booth) => {
                        checkoutPrice += parseFloat(booth.price);
                        document.getElementById(booth.name).style.fill =
                            chooseColor(booth.name);
                    });

                    document.getElementById("checkout-price").innerText =
                        formatRupiah(checkoutPrice);
                }
            },
            error: function (error) {
                createDismissableAlert(
                    "danger",
                    `Failed to load items in cart`,
                    "#cart-alerts-container"
                );
            },
        });
    }

    const svg = document.getElementById("zoomableSVG");
    const container = document.getElementById("svgContainer");
    const zoomLevelText = document.getElementById("zoom-level");
    let scale = 1,
        offsetX = 0,
        offsetY = 0,
        isDragging = false;

    function updateTransform() {
        // Hitung offsetconstant secara progresif
        let minOffset = 100;
        let maxOffset = 300;
        let maxScale = 3; // Maksimal scale yang kamu ingin handle

        let clampedScale = Math.min(scale, maxScale); // Hindari offset terlalu besar saat scale besar
        let offsetconstant =
            minOffset +
            (clampedScale - 1) * ((maxOffset - minOffset) / (maxScale - 1));

        offsetX = Math.min(
            Math.max(offsetX, -offsetconstant * scale),
            offsetconstant * scale
        );
        offsetY = Math.min(
            Math.max(offsetY, -offsetconstant * scale),
            offsetconstant * scale
        );

        svg.style.transform = `translate(${offsetX}px, ${offsetY}px) scale(${scale})`;
        zoomLevelText.textContent = `${Math.round(scale * 100)}%`;
    }

    $("#zoom-in").click(() => {
        if (scale < 4.0) {
            scale += 0.1;
            updateTransform();
        }
    });
    $("#zoom-out").click(() => {
        if (scale > 0.2) scale -= 0.1;
        updateTransform();
    });

    container.addEventListener("mousedown", (e) => {
        isDragging = true;
        startX = e.clientX - offsetX;
        startY = e.clientY - offsetY;
        container.style.cursor = "grabbing";
    });
    container.addEventListener("mousemove", (e) => {
        if (isDragging) {
            offsetX = e.clientX - startX;
            offsetY = e.clientY - startY;
            updateTransform();
        }
    });
    container.addEventListener("mouseup", () => {
        isDragging = false;
        container.style.cursor = "grab";
    });
    container.addEventListener("mouseleave", () => {
        isDragging = false;
        container.style.cursor = "grab";
    });

    $(document).ready(() => {
        initBooths();

        const selectedBooths = JSON.parse(
            localStorage.getItem("selectedBooths")
        );
        if (!selectedBooths) {
            document.getElementById("booth-selected").style.display = "none";
            return;
        }

        $.get(
            route("booth.get-booth-details", { id: selectedBooths }),
            (result) => {
                if (result.success) {
                    document.getElementById(
                        "booth-selected-empty"
                    ).style.display = "none";
                    document.getElementById(selectedBooths).style.fill =
                        chooseColor(selectedBooths);
                    const { name, price, description } = result.data.booth;
                    document.getElementById("booth-in-choice-name").innerText =
                        name;
                    document.getElementById("booth-in-choice-price").innerText =
                        formatRupiah(price);
                    document.getElementById(
                        "booth-in-choice-description"
                    ).innerText = description;
                    document.getElementById(
                        "booth-in-choice-color"
                    ).style.backgroundColor = chooseColor(selectedBooths);
                    document.getElementById(selectedBooths).style.fill =
                        chooseColor(selectedBooths);
                }
            }
        ).fail(console.error);
    });

    function initBooths() {
        $.ajax({
            url: route("booth.get-booths", { flag: "unavailable" }),
            type: "GET",
            headers: {
                "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
            },
            success: function (result) {
                const unavailableBooths = result.data.booths;

                unavailableBooths.forEach((booth) => {
                    const boothElement = document.getElementById(booth.name);
                    boothElement.style.fill = chooseColor(booth.name);
                    boothElement.style.pointerEvents = "none";

                    boothElement.style.opacity = "0.2";
                    boothElement.style.cursor = "not-allowed";
                });
            },
            error: console.error,
        });

        initBoothInCart();
    }
}

function showModalDeleteBoothInCart(boothId) {
    let alertBox = document.getElementById(`alert-${boothId}`);
    if (alertBox) {
        alertBox.classList.remove("d-none"); // Tampilkan alert
    }
}

function hideAlert(boothId) {
    let alertBox = document.getElementById(`alert-${boothId}`);
    if (alertBox) {
        alertBox.classList.add("d-none"); // Sembunyikan alert
    }
}

function deleteBoothInCart(boothId) {
    $.ajax({
        url: route("booth.delete-booth-in-cart", { id: boothId }),
        type: "DELETE",
        headers: {
            "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
        },
        success: function (result) {
            if (result.success) {
                $(`#cart-item-${boothId}`).remove();
            }
            // console.log(result)
            const removedBooth = result.data.removedBooth;
            const booths = result.data.booths;
            var checkoutPrice = 0.0;
            booths.forEach((booth) => {
                checkoutPrice += parseFloat(booth.price);
            });
            document.getElementById("checkout-price").innerText =
                formatRupiah(checkoutPrice);
            document.getElementById(removedBooth.name).style.fill = "#fff";
            createDismissableAlert(
                "info",
                `Booth Successfully removed from cart`,
                "#cart-alerts-container",
                3
            );
        },
        error: function (error) {
            createDismissableAlert(
                "danger",
                `Failed to remove this item`,
                "#cart-alerts-container",
                3
            );
        },
    });
}
