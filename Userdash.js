function prof(){
     document.getElementById("side").style.display="block";


}
function test(){
     document.getElementById("test").style.color="#186097";
     document.getElementById("test").style.borderBottom= "3px solid #186097";

}
function pay(){
     document.getElementById("pay").style.color="#186097";
     document.getElementById("pay").style.borderBottom= "3px solid #186097";
}
function set(){
     document.getElementById("set").style.color="#186097";
     document.getElementById("set").style.borderBottom= "3px solid #186097";
}
function help(){
     document.getElementById("help").style.color="#186097";
     document.getElementById("help").style.borderBottom= "3px solid #186097";
}

let change = document.querySelector("#but1");
 change.addEventListener("click",function(){
        
          this.style.borderTopLeftRadius="4px";
          this.style.borderTopRightRadius="4px";
          this.style.border="1px solid #d5d4d4";
          this.style.padding="7px";
          this.style.borderBottom= "none";
           but2.style.border="none";
           but3.style.border="none";
         

     })
let but2= document.querySelector("#but2");
 but2.addEventListener("click",function(){
        
          this.style.borderTopLeftRadius="4px";
          this.style.borderTopRightRadius="4px";
          this.style.border="1px solid #d5d4d4";
          this.style.padding="7px";
          this.style.borderBottom= "none";
          change.style.border="none";
          but3.style.border="none";

     })
let but3 = document.querySelector("#but3");
 but3.addEventListener("click",function(){
        
          this.style.borderTopLeftRadius="4px";
          this.style.borderTopRightRadius="4px";
          this.style.border="1px solid #d5d4d4";
          this.style.padding="7px";
          this.style.borderBottom= "none";
          change.style.border="none";
          but2.style.border="none";
bu
     })

     document.getElementById("but1").addEventListener("click",function(){
          showTask('task');

     });
     document.getElementById("but2").addEventListener("click",function(){
          showTask('complete');

     });
     document.getElementById("but3").addEventListener("click",function(){
          showTask('miss');

     });

    function showTask(type){
     const tasks = document.querySelector("#tasks");
     const completes = document.querySelector("#completes");
     const missed = document.querySelector("#missed");
     tasks.style.display = "none";
     completes.style.display = "none";
     missed.style.display = "none";
     switch(type){
          case 'task':
           tasks.style.display= "block";
           break;
          case 'complete':
           completes.style.display= "block";
          break;         
          case 'miss':
           missed.style.display= "block";
          break;    
          default:
               tasks.style.display= "block";
     }
    }

    document.getElementById("date").innerHTML=new Date();

