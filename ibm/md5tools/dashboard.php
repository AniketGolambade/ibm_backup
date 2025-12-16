<?php include('header.php'); ?>

    <div class="divborder">

<div class="grid-container">



 <div class="grid-item1"></div>

  <div class="grid-item2"> 
    <p>
    <h2>Convert Plain to MD5</h2>
    </p>
</div>
  <div class="grid-item"></div>  



  <div class="grid-item1">Step :1</div>

  <div class="grid-item2"> 
    <p>
    <a href="deletedata.php" class="btn-download">Clear Data</a>
    </p>
</div>

  <div class="grid-item"></div>  

  <div class="grid-item4">
<p>
    Step: 2
</p>   
</div>
 
  <div class="grid-item5" >  
     <p>Files Supported: CSV</p>
        <label for="uploadingfile" class="btn btn-primary btn-file">Select File</label>
        <!--<input  type="file" name="uploadingfile" id="uploadingfile" hidden required="">-->
         <input type="file" name="uploadingfile" id="uploadingfile" hidden  required="">
        
         <div id="fileList" class="fileList"></div>
        
    </div>
 
        <div class="grid-item6">
            <p>
            <a href="samplecsv.php">Sample CSV</a>
            </p>
        </div>  
        
  <div class="grid-item1">Step :3</div>

  <div class="grid-item"> 
     <button class="btn btn-primary" type="button" name="btnSubmit" onclick="uploadFileHandler()">Upload File</button>
    </div>
    
  <div class="grid-item">   </div>  
</div>
</div>

                <div class="form-group" style="padding:5px;">
                    <div class="progress" id="progressDiv" style="display:none;">
                        <progress id="progressBar" value="0" max="100" style="width:100%; height: 1.2rem;"></progress>
                    </div>
                </div>
                <div class="form-group">
                    <h3 id="status" style="color:#000;font-size:18px"></h3>
                    <p id="uploaded_progress" style="color:#000"></p>
                </div>
 
                

</div>


<script>

document.getElementById("closeBtn").addEventListener("click", function() {
    document.getElementById("successMessage").style.display = "none";
});


setTimeout(function() {
    document.getElementById("successMessage").style.display = "none";
}, 2000);

</script>


<script>

function _(abc) {
    return document.getElementById(abc);
}
function uploadFileHandler() {
    document.getElementById('progressDiv').style.display='block';
    var file = _("uploadingfile").files[0];
    var formdata = new FormData();
    formdata.append("uploadingfile", file);
    var ajax = new XMLHttpRequest();
    ajax.upload.addEventListener("progress", progressHandler, false);
    ajax.addEventListener("load", completeHandler, false);
    ajax.addEventListener("error", errorHandler, false);
    ajax.addEventListener("abort", abortHandler, false);
    ajax.open("POST", "file-upload.php");
    ajax.send(formdata);
    
}
function progressHandler(event) {
    var loaded = new Number((event.loaded / 1048576));
    var total = new Number((event.total / 1048576));
    _("uploaded_progress").innerHTML = "";
    var percent = (event.loaded / event.total) * 100;
    _("progressBar").value = Math.round(percent);
    _("status").innerHTML = Math.round(percent) + "% uploaded";
     
}
function completeHandler(event) {
     _("status").innerHTML = event.target.responseText;
    _("progressBar").value = 0;
    document.getElementById('progressDiv').style.display = 'none';
    var video_id =event.target.responseText;
}
function errorHandler(event) {
    _("status").innerHTML = "Upload Failed";
}
function abortHandler(event) {
    _("status").innerHTML = "Upload Aborted";
}
</script>


<script>
    function displaySelectedFile1() {
        var files = _("uploadingfile").files;
        var fileListDiv = _("fileList");
        fileListDiv.innerHTML = ""; 
        for (var i = 0; i < files.length; i++) {
            var file = files[i];
            var fileName = file.name;
            var listItem = document.createElement("div");
            listItem.classList.add("file-item");

            var fileNameSpan = document.createElement("span");
            fileNameSpan.textContent = fileName;
            listItem.appendChild(fileNameSpan);


            fileListDiv.appendChild(listItem);
        }
    }
    
    _("uploadingfile").addEventListener("change", function() {
    displaySelectedFile1();
});


</script>


