<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Document</title>
<link rel="stylesheet" href="style.css">




</head>

<body>

 <div class="Calculator">



<form method="post">

 <input type="text" id="display" readonly >

 <button type="button" id="digit7" onclick="press(7); move(this)">7</button>

 <button type="button" id="digit8" onclick="press(8); move(this)">8</button>

 <button type="button" id="digit9" onclick="press(9); move(this)">9</button>

 <button type="button" id="operatorPlus" onclick="press('+'); move(this)">+</button>

  

 <button type="button" id="digit4" onclick="press(4); move(this)">4</button>

 <button  type="button" id="digit5" onclick="press(5); move(this)">5</button>

 <button  type="button" id="digit6" onclick="press(6); move(this)">6</button>

 <button type="button" id="operatorMinus" onclick="press('-'); move(this)">-</button>

  

 <button type="button" id="digit1" onclick="press(1); move(this)">1</button>

 <button type="button" id="digit2" onclick="press(2); move(this)">2</button>

 <button type="button" id="digit3" onclick="press(3); move(this)">3</button>

 <button type="button" id="operatorTimes" onclick="press('*'); move(this)">*</button>

  

 <button type="button" id="digit0" onclick="press(0); move(this)">0</button>

 <button type="button" id="clearDisplay" onclick="clearDisplay(); move(this)">C</button>

 <button type="button" id="calculateResult" onclick="calculate(); move(this)">=</button>

  

 </form>

 </div>

 <script>

 let display = "";

 function press(value) {

 display += value;

 console.log(display);

 }

  

 function clearDisplay() {

 display = "";

 console.log(display);

 }

  

 function calculate() {

 try {

 display = eval(display).toString();

 console.log(display);

 } catch (e) {

 console.error("Viga arvutamisel:", e);

 display = "Error";

  }

}

  

 function move(button) {

 const randomX = Math.floor(Math.random() * 200) - 100; // Random X between -100 and 100

 const randomY = Math.floor(Math.random() * 200) - 100; // Random Y between -100 and 100

 button.style.transform = `translate(${randomX}px, ${randomY}px)`;

 }

 </script>

 <script src="./script.js"></script>

</body>

</html>