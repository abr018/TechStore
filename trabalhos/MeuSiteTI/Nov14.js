window.onload = function () {
  const tv = document.getElementById("tv");
  const txtinput = document.querySelector("#txtinput");
  const btdobro = document.getElementById("btdobro");
  const btsoma = document.getElementById("btsoma");
  const btclosure = document.getElementById("btclosure");
  const btpromise = document.getElementById("btpromise");
  const btasync = document.getElementById("btasync");
  const btparidade = document.getElementById("btparidade");
  const btsoman = document.getElementById("btsoman");
  const btfatorial = document.getElementById("btfatorial");
  const btprimo = document.getElementById("btprimo");

  btparidade.addEventListener("click", (evt) => {
    evt.preventDefault();

    let num = Number(txtinput.value);

    tv.innerHTML = fnParidade(num);
});

btsoman.addEventListener("click", (evt) => {
    evt.preventDefault();

    let num = Number(txtinput.value);

    tv.innerHTML = fnSomaN(num);
});

btfatorial.addEventListener("click", (evt) => {
    evt.preventDefault();

    let num = Number(txtinput.value);

    tv.innerHTML = fnFatorial(num);
});

btprimo.addEventListener("click", (evt) => {
    evt.preventDefault();

    let num = Number(txtinput.value);

    tv.innerHTML = fnPrimo(num);
});

  btasync.addEventListener('click',(evt)=>{
     evt.preventDefault();
     myAsync(Number(txtinput.value));
  
});


  btpromise.addEventListener('click',(evt)=>{
     evt.preventDefault();
     tv.innerHTML= `${myPromise(Number(txtinput.value))
 .then((z)=>{
     tv.innerHTML=`Execute o Resolve ${z}`;
     return 2* z;
  }).then((z)=>{
 tv.innerHTML += `<br>Execute o Resolve pela segunda vez ${z}`;

  })

.catch((z)=>{
  tv.innerHTML = `Execute o Reject ${z}`;

})}`;

  }); 

  const fn = outerFunction(0);
  btclosure.addEventListener('click',(evt)=>{
    evt.preventDefault();
    tv.innerHTML= `Novo valor =${fn(Number(txtinput.value))}`;

  });


  btsoma.onclick = (evt) => {
    evt.preventDefault();
    const valores = txtinput.value.split(",").map((e) => Number(e));
    console.log(valores);
    tv.innerHTML = `<h3>Soma de ${valores.join("+")}= ${valores.reduce((ac, e) => ac + e, 0)} </h3>`;
    const h3s = document.querySelectorAll('h3');
    h3s.forEach(e=>e.classList.add("xpto"));

  };

  btdobro.addEventListener("click", (evt) => {
    evt.preventDefault();
    console.log(txtinput.value);

    let num = Number(txtinput.value);
    txtinput.style.color = "red";
    setTimeout(() => {
      txtinput.style.color = "black";
    }, 2000);
    tv.innerHTML = `O dobro de ${num} = ${fnDobro(num)}`;
  });
}; //window onload

async function myAsync(num){
   let x = await myPromise(num).then(z=>2*z).then(z=>z+2).catch(z=>-z);

   let y= await myPromise(num).then(z=>z).catch(z=>-z);
   
   let u=x+y;
 
   tv.innerHTML= `Valor final =${u} x:${x} y:${y}`;

}



function myPromise(num){
  return new Promise((resolve, reject)=>{
   setTimeout(()=>{
     if(num%2==0)resolve(num);
    else reject(num);

   },1000);

  });
}


function outerFunction(inicial){
  let x =(typeof inicial === 'undefined')?0:inicial;
  function inc(delta){
     x +=delta;
      return x;
  }
  return inc;

}


function triplo(x) {
  return 3 * x;
}

const fnDobro = (x) => 2 * x;

function fnParidade(num) {
    if (num % 2 === 0) {
        return "Número par";
    } else {
        return "Número ímpar";
    }
}

function fnSomaN(num) {
    let soma = 0;

    while (num > 0) {
        soma += num;
        num--;
    }

    return soma;
}

function fnFatorial(num) {
    let fat = 1;

    while (num > 1) {
        fat *= num;
        num--;
    }

    return fat;
}

function fnPrimo(num) {
    if (num < 2 || !Number.isInteger(num)) {
        return "Não é primo";
    }

    for (let div = 2; div <= Math.sqrt(num); div++) {
        if (num % div === 0) {
            return "Não é primo";
        }
    }

    return "É primo";
}