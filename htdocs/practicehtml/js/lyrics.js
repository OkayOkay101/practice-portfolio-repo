
let number = 0;

setInterval(updateTime, 2000);

function updateTime() {
    number++;
    if (number === 1) {
        document.getElementById("demo").innerHTML = lyrics1();
    }
    else if (number === 2) {
        document.getElementById("demo").innerHTML = lyrics2();
    }
    else if (number === 3) {
        document.getElementById("demo").innerHTML = lyrics3();
    }
    else if (number === 4) {
        document.getElementById("demo").innerHTML = lyrics4();
    }
    else if (number === 5) {
        document.getElementById("demo").innerHTML = lyrics5();
    }
    else {
        number = 0;
    }
}

function lyrics1() {
    return `The enemy ascended beyond your control`;
}
function lyrics2(){
    return `or was that all your intention?`;
}

function lyrics3() {
    return `They have managed to demolish whatever we made,`;
}

function lyrics4() {
    return `but you're failing to comprehend...`;
}

function lyrics5() {
    return `If they can, they will easily butcher you whole,`;
}