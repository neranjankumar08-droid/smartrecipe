function scale(){
 let p=document.getElementById("person").value;
 document.querySelectorAll("#list li").forEach(li=>{
   let q=li.dataset.q;
   li.querySelector("span").innerText=q*p;
 });
}