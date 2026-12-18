<div id="imageSlider">   
   	<div class="HotTopic">
      	<font>ข่าวที่น่าสนใจ</font>
    </div>              
    <div id="w">
		<div class="slider">
      		<ul class="slides">
                <?php 
					$newsSQL = "SELECT * FROM news_images";
					$quryNeswSQL = mysql_query($newsSQL) or die($newsSQL);
					while($resultNeswSQL = mysql_fetch_array($quryNeswSQL)){
				?>
        				<li class="slide">
          					<figure>
            					<figcaption>
                                <?php
								$newsSQL2 = "SELECT * FROM  brod WHERE brodID = '".$resultNeswSQL["bordID"]."' AND vsitable ='0'";
								$quryNeswSQL2 = mysql_query($newsSQL2) or die($newsSQL2);
								while($resultNeswSQL2 = mysql_fetch_array($quryNeswSQL2)){
								?>
                        
            						<a class="topic" href="bord.php?brod=<?php echo($resultNeswSQL2["mainBrodID"]); ?>&id=<?php echo($resultNeswSQL2["brodID"]); ?>">
            							<?php echo($resultNeswSQL["NeswToppic"]); ?>
                					</a>
                               <?php
								}
								?>
               						<br>               
                					<font class="description">
                						<?php echo($resultNeswSQL["NewsDescription"]); ?>
                					</font>
            					</figcaption>
            						<img src="images/<?php echo($resultNeswSQL["imageName"]); ?>">
          					</figure>
        				</li>
                 <?php
					}
				 ?>        					
      		</ul>
    	</div><!-- @end .slider -->
  	</div><!-- @end #w -->
	<script type="text/javascript">
		$(function(){
  			$('.slider').glide({
    			autoplay: 3000,
    			hoverpause: true, // set to false for nonstop rotate
    			arrowRightText: '&rarr;',
    			arrowLeftText: '&larr;'
  			});
		});
	</script>             
</div>