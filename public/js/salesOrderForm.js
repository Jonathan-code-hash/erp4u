const root = document.getElementById("salesOrderFormPage");
const products = JSON.parse(root.dataset.products || "[]");
let lineIndex = 0;

function escapeHtml(value) {
    return String(value ?? "")
        .replace(/&/g, "&amp;")
        .replace(/</g, "&lt;")
        .replace(/>/g, "&gt;")
        .replace(/"/g, "&quot;")
        .replace(/'/g, "&#39;");
}

function formatMoney(value) {
    return value.toFixed(2).replace(".", ",");
}

function addLine(product) {
    const currentIndex = lineIndex++;
    const rowHtml = `
        <tr class="order-line" data-tax-rate="${escapeHtml(product.taxRate)}">
            <td>${escapeHtml(product.code)} ${escapeHtml(product.description)}
                <input type="hidden" name="lines[${currentIndex}][productCode]"
                    value="${escapeHtml(product.code)}">
            </td>
            <td><input name="lines[${currentIndex}][quantity]" class="form-control line-quantity"
                type="number" step="0.001" min="0.001" value="1"></td>
            <td class="text-end line-price">${escapeHtml(product.salePrice)}</td>
            <td class="stock-quantity">${escapeHtml(product.quantity)}</td>
            <td>${escapeHtml(product.taxRate)}%</td>
            <td class="text-end line-net">0,00</td>
            <td><button type="button" class="btn btn-danger btn-sm btn-remove-line">X</button></td>
        </tr>`;
    $("#orderLinesTable tbody").append(rowHtml);
    updateTotals();
}

function updateTotals() {
    let totalNet = 0;
    let totalTax = 0;
    $("#orderLinesTable tbody tr.order-line").each(function () {
        const quantity = parseFloat($(this).find(".line-quantity").val()) || 0;
        const unitPrice = parseFloat(
            $(this).find(".line-price").text().replace(",", "."),
        ) || 0;
        const taxRate = parseFloat($(this).data("tax-rate")) || 0;
        const lineNet = quantity * unitPrice;
        const taxAmount = lineNet * (taxRate / 100);
        $(this).find(".line-net").text(formatMoney(lineNet));
        totalNet += lineNet;
        totalTax += taxAmount;
    });
    const discount = parseFloat($("#financialDiscount").val()) || 0;
    $("#totalNet").text(formatMoney(totalNet));
    $("#totalTax").text(formatMoney(totalTax));
    $("#totalGross").text(formatMoney(Math.max(totalNet + totalTax - discount, 0)));
}

products.forEach(function (product) {
    const label = `${product.code} · ${product.description} · Stock ${product.quantity} · IVA ${product.taxRate}%`;
    $("#productPicker").append(new Option(label, product.code));
});

$("#btnAddLine").on("click", function () {
    const product = products.find((item) => item.code === $("#productPicker").val());
    if (product) {
        addLine(product);
    }
});

$(document).on("input", ".line-quantity, #financialDiscount", updateTotals);
$(document).on("click", ".btn-remove-line", function () {
    $(this).closest("tr").remove();
    updateTotals();
});
