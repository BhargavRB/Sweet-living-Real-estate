$c=0;
$("i[passbtn]").on("click",function(){
    $c++;
    if($c==1)
    {
        $("input[showpass]").attr("type","text");
        $(this).attr("title","Hide Password").removeClass("fa-eye-slash").addClass("fa-eye");
    }
    else{
        $("input[showpass]").attr("type","password");
        $c=0;
        $(this).attr("title","Show Password").removeClass("fa-eye").addClass("fa-eye-slash");
        
        
    }
});

$("i[passbtn1]").on("click",function(){
    $c++;
    if($c==1)
    {
        $("input[showpass1]").attr("type","text");
        $(this).attr("title","Hide Password").removeClass("fa-eye-slash").addClass("fa-eye");
    }
    else{
        $("input[showpass1]").attr("type","password");
        $c=0;
        $(this).attr("title","Show Password").removeClass("fa-eye").addClass("fa-eye-slash");
        
        
    }
});
$("i[passbtn2]").on("click",function(){
    $c++;
    if($c==1)
    {
        $("input[showpass2]").attr("type","text");
        $(this).attr("title","Hide Password").removeClass("fa-eye-slash").addClass("fa-eye");
    }
    else{
        $("input[showpass2]").attr("type","password");
        $c=0;
        $(this).attr("title","Show Password").removeClass("fa-eye").addClass("fa-eye-slash");
        
        
    }
});
// for Alert success... 
setTimeout(function(){
  $('.my-alert').fadeOut();  
},4000);

// for fail Alert....
setTimeout(function(){
  $('.my-alert2').fadeOut();  
},4000);

