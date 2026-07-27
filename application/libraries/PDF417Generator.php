<?php

class PDF417Generator
{
	public function generate($text)
	{

		// require_once("./vendor/intervention/image/src/Intervention/Image/File.php");
		// require_once("./vendor/intervention/image/src/Intervention/Image/File.php");
		// require_once("./vendor/intervention/image/src/Intervention/Image/File.php");
		// require_once("./vendor/intervention/image/src/Intervention/Image/File.php");
		// require_once("./vendor/intervention/image/src/Intervention/Image/File.php");
		// require_once("./vendor/intervention/image/src/Intervention/Image/File.php");
		// require_once("./vendor/intervention/image/src/Intervention/Image/File.php");
		// require_once("./vendor/intervention/image/src/Intervention/Image/File.php");
		// require_once("./vendor/intervention/image/src/Intervention/Image/File.php");
		// require_once("./vendor/intervention/image/src/Intervention/Image/File.php");
		// require_once("./vendor/intervention/image/src/Intervention/Image/File.php");
		// require_once("./vendor/intervention/image/src/Intervention/Image/File.php");
		// require_once("./vendor/intervention/image/src/Intervention/Image/File.php");
		// require_once("./vendor/intervention/image/src/Intervention/Image/File.php");
		// require_once("./vendor/intervention/image/src/Intervention/Image/File.php");
		// require_once("./vendor/intervention/image/src/Intervention/Image/File.php");
		// require_once("./vendor/intervention/image/src/Intervention/Image/File.php");
		require_once("./vendor/intervention/image/src/Intervention/Image/File.php");
		require_once("./vendor/intervention/image/src/Intervention/Image/AbstractDriver.php");
		// require_once("./vendor/intervention/image/src/Intervention/Image/Gd/Driver.php");
		require_once("./vendor/intervention/image/src/Intervention/Image/Imagick/Driver.php");


		require_once("./vendor/intervention/image/src/Intervention/Image/Image.php");
		require_once("./vendor/intervention/image/src/Intervention/Image/AbstractColor.php");
		// require_once("./vendor/intervention/image/src/Intervention/Image/Gd/Color.php");
		// require_once("./vendor/intervention/image/src/Intervention/Image/ImageManager.php");

		// require_once("./vendor/bigfish/pdf417/src/RendererInterface.php");
		require_once("./vendor/bigfish/pdf417/src/Renderers/AbstractRenderer.php");
		require_once("./vendor/bigfish/pdf417/src/Renderers/ImageRenderer.php");
		require_once("./vendor/bigfish/pdf417/src/Renderers/SvgRenderer.php");
		require_once("./vendor/bigfish/pdf417/src/EncoderInterface.php");
		require_once("./vendor/bigfish/pdf417/src/Encoders/NumberEncoder.php");
		require_once("./vendor/bigfish/pdf417/src/Encoders/ByteEncoder.php");
		require_once("./vendor/bigfish/pdf417/src/Encoders/TextEncoder.php");
		require_once("./vendor/bigfish/pdf417/src/DataEncoder.php");
		require_once("./vendor/bigfish/pdf417/src/ReedSolomon.php");
		require_once("./vendor/bigfish/pdf417/src/Codes.php");
		// require_once("./vendor/bigfish/pdf417/src/BarcodeData.php");

		require_once("./vendor/bigfish/pdf417/src/PDF417.php");

		// Encode the data, returns a BarcodeData object
		$pdf417 = new PDF417();
		$data = $pdf417->encode($text);

		// print_r($data);

		// Create a PNG image
		$renderer = new ImageRenderer([
		    'format' => 'png'
		]);

		print_r($renderer);

		$image = $renderer->render($data);

		print_r($image);

		// // echo $image->encoded;

		// // // Create an SVG representation
		// // $renderer = new SvgRenderer([
		// //     'color' => 'black',
		// // ]);

		// return $renderer->render($data);

	}


}