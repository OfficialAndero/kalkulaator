// script.js

// Globaalne muutuja display väärtuse hoidmiseks
let display = "";

// Funktsioon, mis lisab vajutatud numbri või operaatori ekraanile
function press(value) {
    display += value;
    document.getElementById("display").value = display;
}

// Funktsioon ekraani tühjendamiseks
function clearDisplay() {
    display = "";
    document.getElementById("display").value = display;
}

// Funktsioon arvutuse tegemiseks
function calculate() {
    try {
        display = eval(display).toString();
        document.getElementById("display").value = display;
    } catch (e) {
        console.error("Viga arvutamisel:", e);
        display = "Error";
        document.getElementById("display").value = display;
    }
}

// Funktsioon nupu liigutamiseks juhuslikule kohale ekraanil
function move(button) {
    const maxX = window.innerWidth - button.offsetWidth;
    const maxY = window.innerHeight - button.offsetHeight;

    const randomX = Math.floor(Math.random() * maxX);
    const randomY = Math.floor(Math.random() * maxY);

    button.style.position = "fixed"; // et liiguks kogu ekraanil
    button.style.left = randomX + "px";
    button.style.top = randomY + "px";
}
