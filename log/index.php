<?php
if (isset($_FILES) && isset($_FILES['data'])) {
  // print("Received file: ".$_FILES['data']['tmp_name']);
  $newlog = file_get_contents($_FILES['data']['tmp_name'])."\n";
  $fn = $_POST['srcid'];
  //print("<pre>".$newlog."</pre>");
  if(ctype_alnum($fn)) {
    file_put_contents($fn, $newlog, FILE_APPEND);
  } else {
    print('Error: filename'.$fn.' not acceptable!');
  }
  // print("Saved to ".$fn);
} else {

  print("Usage: <code>curl -i -X POST -H \"Content-Type: multipart/form-data\" -F \"data=@logfile.log\" -F \"srcid=myservice\" http://nb3.ch/log/</code>\n");

}
?>