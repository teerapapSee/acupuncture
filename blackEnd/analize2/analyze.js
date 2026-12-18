function showmodel(){
		window.top.videoIntro.style.display = "none";
		window.top.question.style.display = "none";
		window.top.showResult.style.display = "none";
		window.top.model.style.display = "block";
	}
	function callblackPoit(poit) {
   		window.top.open("../../showmodel.php?poit="+poit,'_self',false);		   			
	} 