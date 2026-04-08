const form = document.getElementById("addForm");
const body = document.getElementById("portfolioBody");


form.addEventListener("submit", function (e) {
  e.preventDefault();

  const symbol = document.getElementById("symbolInput").value;
  const qty = document.getElementById("qtyInput").value;

  fetch("save.php", {
    method: "POST",
    headers: {
      "Content-Type": "application/x-www-form-urlencoded"
    },
    body: `symbol=${symbol}&quantity=${qty}`
  }).then(() => {
    loadData();
  });
});


function loadData() {
  fetch("getData.php")
    .then(res => res.json())
    .then(data => {

      body.innerHTML = "";

      if (data.length === 0) {
        body.innerHTML = `<tr><td colspan="6">No stocks added</td></tr>`;
        return;
      }

      data.forEach(stock => {

        const value = (stock.price * stock.quantity).toFixed(2);
        
        const row = `
          <tr>
            <td>${stock.symbol}</td>
            <td>${stock.company}</td>
            <td>${stock.quantity}</td>
            <td>${stock.price}</td>
            <td>${value}</td>
            <td><button onclick="deleteStock('${stock.symbol}')">X</button></td>
          </tr>
        `;

        body.innerHTML += row;
      });

    });
}


function deleteStock(id) {
  fetch("delete.php", {
    method: "POST",
    headers: {
      "Content-Type": "application/x-www-form-urlencoded"
    },
    body: `id=${id}`
  }).then(() => {
    loadData();
  });
}


loadData();