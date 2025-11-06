window.onload = function() {
  const imgs = document.querySelectorAll("img");
  const basket = document.getElementById("basket");
  const basketStat = document.getElementById("basketstat");
  const text = document.getElementById("text1");
  const btnText = document.getElementById("chtext");
  const btnBg = document.getElementById("bccol");
  const title = document.querySelector("h1");

  let flowerCount = 0;

  btnText.addEventListener("click", function() {
    let color = prompt("Masukan Warna Text:");
    if (color) {
      text.style.color = color;   
      title.style.color = color;  
    }
  });

  btnBg.addEventListener("click", function() {
    let bgColor = prompt("Masukan Warna Background:");
    if (bgColor) document.body.style.backgroundColor = bgColor;
  });

    imgs.forEach(img => {
    img.addEventListener("click", function() {
      const clone = img.cloneNode(true);
      clone.addEventListener("click", function() {
        basket.removeChild(clone);
        flowerCount--;
        basketStat.textContent = `The flower basket currently contains ${flowerCount} flowers.`;
      });
      basket.appendChild(clone);
      flowerCount++;
      basketStat.textContent = `The flower basket currently contains ${flowerCount} flowers.`;
    });
  });
}