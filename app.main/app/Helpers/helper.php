<?php

use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

function cleanFolderName($name, $char): string
{
    return ucwords(implode(' ', explode($char, $name)));
}

function makeHash($string , $salt = '')
{
	return hash('sha256', $string . $salt);
}

function salt()
{
	return substr( str_replace( '+' , '.' , base64_encode(sha1(microtime(true) , true))) , 0 , 22 );
}

function unique()
{
	return (md5(uniqid().microtime()));
}

function randHash($length = 32)
{
	return substr(md5(openssl_random_pseudo_bytes(20).microtime()), - $length);
}

function randCode(int $min = 123456, int $max = 678910)
{
	return ((int) rand($min, $max) + (int) unique());
}

function generateReferenceNo(int $length = 32)
{
    return randHash($length);
}


/**
 * Formats values with currencies of choice
 * Just an extension of number_format method in PHP to work with currencies
 * @param string $currency
 * @param float $value
 * @param int $decimals
 * @param string $decimal_separator
 */
function currencyNumberFormat(string $currency, float $value, int $decimals = 2, ?string $decimal_separator = '.')
{
	return $currency ." ". number_format($value, $decimals, $decimal_separator);
}

function relocateFile($from, $to, $name, $prefix, $disk) {
	$filename = strtoupper(substr(class_basename($from), 0, 4)) . substr(class_basename($from), 4);
	$name     = strtoupper(Str::snake($name));
	$prefix   = strtoupper(Str::snake($prefix));
	$randHash = generateReferenceNo(16);
	$newName  = "{$prefix}_{$randHash}_{$name}_{$filename}";
	$to       = "{$to}//{$newName}";
	return (Storage::disk($disk)->exists($from) && Storage::disk($disk)->move($from, $to)) ? $newName : null;
};

function renameFile($from, $to, $name, $prefix) {
	$filename = strtoupper(substr(class_basename($from), 0, 4)) . substr(class_basename($from), 4);
	$name     = strtoupper(Str::snake($name));
	$prefix   = strtoupper(Str::snake($prefix));
	$randHash = generateReferenceNo(16);
	$newName  = "{$prefix}_{$randHash}_{$name}_{$filename}";
	$to       = "{$to}//{$newName}";

	return (object) [
		'from'     => $from,
		'to'       => $to,
		'filename' => $newName,
	];
};

function implodeArrayToSentence(array $items) {
	if(count($items) > 1) {
		$lastItem       = array_pop($items); // Remove and get the last element from the array
		$itemsSentence  = implode(', ', $items); // Join the remaining elements with a comma and space
		$itemsSentence .= ' and ' . $lastItem; // Add "and" if there are other elements in the string
		
		return $itemsSentence;
	} else {
		return empty($items) ? null : $items[0];
	}
}

function numberToWord($num = '') {
	$num    = ( string ) ( ( int ) $num );
	if( ( int ) ( $num ) && ctype_digit( $num ) )
	{
		$words  = array( );
		$num    = str_replace( array( ',' , ' ' ) , '' , trim( $num ) );

		$list1  = array('','one','two','three','four','five','six','seven',
			'eight','nine','ten','eleven','twelve','thirteen','fourteen',
			'fifteen','sixteen','seventeen','eighteen','nineteen');
		$list2  = array('','ten','twenty','thirty','forty','fifty','sixty',
			'seventy','eighty','ninety','hundred');
		$list3  = array('','thousand','million','billion','trillion',
			'quadrillion','quintillion','sextillion','septillion',
			'octillion','nonillion','decillion','undecillion',
			'duodecillion','tredecillion','quattuordecillion',
			'quindecillion','sexdecillion','septendecillion',
			'octodecillion','novemdecillion','vigintillion');
		
		$num_length = strlen( $num );
		$levels = ( int ) ( ( $num_length + 2 ) / 3 );
		$max_length = $levels * 3;
		$num    = substr( '00'.$num , -$max_length );
		$num_levels = str_split( $num , 3 );
		
		foreach( $num_levels as $num_part )
		{
			$levels--;
			$hundreds   = ( int ) ( $num_part / 100 );
			$hundreds   = ( $hundreds ? ' ' . $list1[$hundreds] . ' Hundred' . ' ' : '' );
			$tens       = ( int ) ( $num_part % 100 );
			$singles    = '';
			
			if( $tens < 20 ) { $tens = ( $tens ? ' ' . $list1[$tens] . ' ' : '' ); } else { $tens = ( int ) ( $tens / 10 ); $tens = ' ' . $list2[$tens] . ' '; $singles = ( int ) ( $num_part % 10 ); $singles = ' ' . $list1[$singles] . ' '; } $words[] = $hundreds . $tens . $singles . ( ( $levels && ( int ) ( $num_part ) ) ? ' ' . $list3[$levels] . ' ' : '' ); } $commas = count( $words ); if( $commas > 1 )
		{
			$commas = $commas - 1;
		}
		
		$words  = implode( ', ' , $words );
		
		$words  = trim( str_replace( ' ,' , ',' , ucwords( $words ) )  , ', ' );
		if( $commas )
		{
			$words  = str_replace( ',' , ' and' , $words );
		}
		
		return $words;
	}
	else if( ! ( ( int ) $num ) )
	{
		return 'Zero';
	}
	return '';
}

/**
 * Download a file from an S3 bucket.
 *
 * @param string $path The path to the file in the S3 bucket.
 * @param string $filename The name of the file to be downloaded.
 * @return \Illuminate\Http\Response The file download response.
 */
function s3FileDownload($path, $filename)
{
	if (!Storage::disk('s3')->exists($path))
		abort(404);

	$file    = Storage::disk('s3')->get($path);
	$headers = [
		# 'Content-Type' => 'text/csv', 
		'Content-Description' => 'File Transfer',
		'Content-Disposition' => "attachment; filename={$filename}",
		'filename' => $filename
	];

	return response($file, 200, $headers);
};


function generateDownloadHash(string $path, string $filename, string $disk) {
	$fileDownloadProperties = json_encode([
		'path'     => $path,
		'filename' => $filename,
		'disk'     => $disk,
		'mode'     => 'download'
	]);
	$fileDownloadLinkHashed = \Illuminate\Support\Facades\Crypt::encrypt($fileDownloadProperties);
	return $fileDownloadLinkHashed;
}