<?php
class BookingUltraCropImage{
 //code here
 	var $imgSrc,$myImage,$cropHeight,$cropWidth,$x,$y,$thumb; 
 
	
	function __construct( )
	{
	  
	}
	
	function setDimensions ($x, $y, $width, $height)
	{
	   $this->cropWidth   = $width; 
	   $this->cropHeight  = $height; 						 
						 
	//getting the top left coordinate
	   $this->x = $x;
	   $this->y = $y;
	
	}
	
	function setImage($image)
	{
	//echo $image;
	//Your Image
	   $this->imgSrc = $image; 

						 
	//getting the image dimensions
	   list($width, $height) = getimagesize($this->imgSrc); 
	//    $extorig=substr ($this->imgSrc, -3); 
	   $extorig = pathinfo($this->imgSrc, PATHINFO_EXTENSION);
	
	    $ext=strtolower($extorig);
		 switch($ext)
		  {
		   case 'png' : $this->myImage = imagecreatefrompng($this->imgSrc);
		   break;
		   case 'jpg' : $this->myImage = imagecreatefromjpeg($this->imgSrc);
		   break;
		   case 'jpeg' : $this->myImage = imagecreatefromjpeg($this->imgSrc);
		   break;
		   case 'gif' : $this->myImage = imagecreatefromgif($this->imgSrc);
		   break;

		   
		  }
				  
						 
	//create image from the jpeg
	  // $this->myImage = imagecreatefromjpeg($this->imgSrc) or die("Error: Cannot find image!"); 
				
		   if($width > $height) $biggestSide = $width; //find biggest length
		   else $biggestSide = $height; 
						 
	//The crop size will be half that of the largest side 
	  // $cropPercent = .5; // This will zoom in to 50% zoom (crop)
	   
	   
	   //The crop size will be half that of the largest side 
//	   $cropPercent = .5; // This will zoom in to 50% zoom (crop)
//	   $this->cropWidth   = $biggestSide*$cropPercent; 
//	   $this->cropHeight  = $biggestSide*$cropPercent; 
////						 
////						 
////	//getting the top left coordinate
//	   $this->x = ($width-$this->cropWidth)/2;
//	   $this->y = ($height-$this->cropHeight)/2;

				 
	} 
	
	function createThumb()
	{
/*
	  $thumbSizeW = $this->cropWidth; // will create a 250 x 250 thumb
	  $thumbSizeH = $this->cropHeight; // will create a 250 x 250 thumb

	  $this->thumb = imagecreatetruecolor($thumbSizeW, $thumbSizeH); 

	//  imagesavealpha($dst_img, true);      
	 // imagealphablending($dst_img, true); 
	 
	  /* fix PNG transparency issues                      
	 imagefill($this->thumb, 0, 0, IMG_COLOR_TRANSPARENT);         
	 imagesavealpha($this->thumb, true);      
	 imagealphablending($this->thumb, true); 
	imagecopyresampled($this->thumb, $this->myImage, 0, 0,$this->x, src_y: $this->y, dst_width: $thumbSizeW, dst_height: $thumbSizeH, src_width: $this->cropWidth, src_height: $this->cropHeight); 
*/
$thumbSizeW = $this->cropWidth;  // Desired thumbnail width (e.g., 250)
$thumbSizeH = $this->cropHeight; // Desired thumbnail height (e.g., 250)

// Create the destination thumbnail image
$this->thumb = imagecreatetruecolor($thumbSizeW, $thumbSizeH);

// Enable transparency for PNGs
imagealphablending($this->thumb, false); // Important: disable blending before fill
imagesavealpha($this->thumb, true);      // Preserve alpha channel
$transparent = imagecolorallocatealpha($this->thumb, 0, 0, 0, 127); // Fully transparent
imagefill($this->thumb, 0, 0, $transparent); // Fill with transparency

// Copy and resample the source image into the thumbnail
imagecopyresampled(
    $this->thumb,         // Destination image
    $this->myImage,       // Source image
    0, 0,                 // Destination X, Y
    $this->x, $this->y,   // Source X, Y (crop start)
    $thumbSizeW, $thumbSizeH, // Destination width/height
    $this->cropWidth, $this->cropHeight // Source width/height
);


	} 
	
	function renderImage($dest)
	{
		
		$info = pathinfo($dest);

        $ext = $info['extension'];
		$ext=strtolower($ext);
		

	 switch($ext)
                  {
                   case 'png' : $img = imagepng($this->thumb ,$dest,9);
                   break;
                   case 'jpg' : $img = imagejpeg($this->thumb ,$dest,100);
                   break;
                   case 'jpeg' : $img = imagejpeg($this->thumb ,$dest,100);
				  // case 'jpeg' : $img = imagejpeg($this->thumb ,$dest);
                   break;
                   case 'gif' : $img = imagegif($this->thumb,"$dest");
                   break;
                  }
				  
				  		 
	  //header('Content-type: image/jpeg');	  
	  //imagejpeg($this->thumb);
	  imagedestroy($this->thumb); 
	}
	
}  
$key = "imagecrop";
$this->{$key} = new BookingUltraCropImage();