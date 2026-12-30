const root = document.getElementById("purchaseOrderFormPage");
const products = JSON.parse(root.dataset.products || "[]");
const initialLines = JSON.parse(root.dataset.initialLines || "[]");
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

function addLine(product, quantity = 1, unitPrice = 0) {
    const currentIndex = lineIndex++;
    const rowHtml = `
        <tr class="order-line" data-tax-rate="${escapeHtml(product.taxRate)}">
        <td>${escapeHtml(product.code)} ${escapeHtml(product.description)}
        <input type="hidden" name="lines[${currentIndex}][productCode]"
        value="${escapeHtml(product.code)}"></td>
        <td><input name="lines[${currentIndex}][quantity]" class="form-control line-quantity"
        type="number" step="0.001" min="0" value="${quantity}"></td>
        <td><input name="lines[${currentIndex}][unitPrice]" class="form-control line-price"
        type="number" step="0.01" min="0" value="${unitPrice}"></td>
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
        const unitPrice = parseFloat($(this).find(".line-price").val()) || 0;
        const taxRate = parseFloat($(this).data("tax-rate")) || 0;
        const lineTotal = quantity * unitPrice;
        const taxAmount = lineTotal * (taxRate / 100);
        $(this).find(".line-net").text(formatMoney(lineTotal));
        totalNet += lineTotal;
        totalTax += taxAmount;
    });
    const discount = parseFloat($("#financialDiscount").val()) || 0;
    $("#totalNet").text(formatMoney(totalNet));
    $("#totalTax").text(formatMoney(totalTax));
    $("#totalGross").text(
        formatMoney(Math.max(totalNet + totalTax - discount, 0)),
    );
}

products.forEach(function (p) {
    const label = p.code + " · " + p.description + " · IVA " + p.taxRate + "%";
    $("#productPicker").append(new Option(label, p.code));
});
$("#btnAddLine").on("click", function () {
    const product = products.find((p) => p.code === $("#productPicker").val());
    if (product) {
        addLine(product);
    }
});
$(document).on(
    "input",
    ".line-quantity, .line-price, #financialDiscount",
    updateTotals,
);
$(document).on("click", ".btn-remove-line", function () {
    $(this).closest("tr").remove();
    updateTotals();
});
initialLines.forEach(function (line) {
    const product = products.find((p) => p.code === String(line.productCode));
    if (product) {
        addLine(product, line.quantity, line.unitPrice);
    }
});
updateTotals();
