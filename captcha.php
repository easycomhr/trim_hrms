<div id="hinh_captcha">
								    		
<?php

        $m=array(0,1,2,3,4,5,6,7,8,9);//khai bao 1 array gom cac con so ban co the them chu vao(a,b,d..)

        $a=count($m)-1;//dem trong mang m va chi lay 8 so vi minh chi muon lay ngau nhien trong 8 so  kq:  9-1

        $kq='';//khai bao bien kq de gan vao gia tri cua hidden field 

        for($i=0;$i<5;$i++){//cho vong lap chay

           $b=rand(0,9);//lay ngau nhien 1 so  vd: 3

               $c=$m[$b];//gan vao bien c gia tri  là $m=[3]; lay gia tri thú 3 trong mang

               $kq=$kq.$c;//tiep tuc noi them vao bien kq

?>      

                       <img src="includes/captcha/captcha/captcha/<?php echo $c;?>.PNG" width="15" >

<?php      } ?>
								    		
					<input name="hid_captcha" type="hidden" id="hid_captcha" value="<?php echo $kq; ?>">			    		
</div>
