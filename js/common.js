function processSalesReports(type){
	if (type == "PDF"){
		document.frmReport.typeReport.value = "PDF";
	}else{
		document.frmReport.typeReport.value = "Excel";
	}
	document.frmReport.submit();
}

function changeOption(type){
    if (type == "0"){
        document.frm.SalesPersonCode.disabled = true;
    }else{
        document.frm.SalesPersonCode.disabled = false;
    }

}

function changeOptionSalesReports(){

	document.frmReport.report.value = "0";
	document.frmReport.submit();

}

function goToPage(page){

	window.location.href = page;

}

function confirmDelete(yes_page,no_page){

    if (confirm("Are you sure to delete this item?\n Click Yes to delete, click Cancel to abort and may take default action","Yes","Cancel")){
		window.location.href = yes_page;
	} else {
		//alert(no_page);
		if (no_page.length>0){
			window.location.href = no_page;
		}	
	}

}

function confirmCalculate(){

    if (confirm("Are you sure you want to calculate ?","Yes","No")){
		return true;
	} else {
		return false;
	}
}

function processProduce(stockid, location){
	document.frm.SelectedStockId.value = stockid;
	document.frm.SelectedLocation.value = location;	
}

function processGenerate(){
	var itop = screen.height/2 - 250;
	var ileft = screen.width/2 - 200;
	conf = 'toolbar=no,location=no,directories=no,status=no,menubar=no,scrollbars=no,resizable=no,copyhistory=no,width=430,height=175,top=' + itop + ',left=' + ileft;
	window.open('Wait.php','resultsWindow',conf);

}

function checkAll(frmName,objName)
{
	var iElement = frmName.elements;
    for (var i=0; i < iElement.length; i++)
	{
    	if ( (iElement[i].type.toString() == 'checkbox') && (iElement[i].name == objName))
		iElement[i].checked = true;  
	}    
}

function clearAll(frmName,objName)
{
	var iElement = frmName.elements;
	for (var i=0; i < iElement.length; i++) 
	{
		if ((iElement[i].type.toString()=='checkbox') && (iElement[i].name == objName))
		iElement[i].checked = false;
	}
}


//------------------------------------------------------------------
//
//                      AJAX Functions
//
//------------------------------------------------------------------
function getXMLHTTPRequest()
{
var request = false;
if(window.XMLHTTPRequest)
   {
   request = new XMLHTTPRequest();
   } else {
   if(window.ActiveXObject)
     {
     try
         {
         request = new ActiveXObject("Msml2.XMLHTTP");
         }
     catch(err1)
         {
         try
              {
                 request = new ActiveXObject("Microsoft.XMLHTTP");
             }
         catch(err2)
             {
             request = false;
             }
         }
     }
   }
return request;
}

function callAHAH(url, pageElement, callMessage) {
     document.getElementById(pageElement).innerHTML = callMessage;
     try {
     req = new XMLHttpRequest(); /* e.g. Firefox */
     } catch(e) {
       try {
       req = new ActiveXObject("Msxml2.XMLHTTP");
  /* some versions IE */
       } catch (e) {
         try {
         req = new ActiveXObject("Microsoft.XMLHTTP");
  /* some versions IE */
         } catch (E) {
          req = false;
         }
       }
     }
     req.onreadystatechange = function() {responseAHAH(pageElement);};
     req.open("GET",url,true);
     req.send(null);
}

function responseAHAH(pageElement) {
   var output = '';
   if(req.readyState == 4) {
      if(req.status == 200) {
         output = req.responseText;
         document.getElementById(pageElement).innerHTML = output;
         }
      }
}

//----------------------------------------------------------------
//
//				Mouse changing functions		
//
//----------------------------------------------------------------
/**
 * This array is used to remember mark status of rows in browse mode
 */
var marked_row = new Array;


/**
 * Sets/unsets the pointer and marker in browse mode
 *
 * @param   object    the table row
 * @param   integer  the row number
 * @param   string    the action calling this script (over, out or click)
 * @param   string    the default background color
 * @param   string    the color to use for mouseover
 * @param   string    the color to use for marking a row
 *
 * @return  boolean  whether pointer is set or not
 */
function setPointer(theRow, theRowNum, theAction, theDefaultColor, thePointerColor, theMarkColor)
{
    var theCells = null;

    // 1. Pointer and mark feature are disabled or the browser can't get the
    //    row -> exits
    if ((thePointerColor == '' && theMarkColor == '')
        || typeof(theRow.style) == 'undefined') {
        return false;
    }

    // 1.1 Sets the mouse pointer to pointer on mouseover and back to normal otherwise.
    if (theAction == "over" || theAction == "click") {
        theRow.style.cursor='pointer';
    } else {
        theRow.style.cursor='default';
    }

    // 2. Gets the current row and exits if the browser can't get it
    if (typeof(document.getElementsByTagName) != 'undefined') {
        theCells = theRow.getElementsByTagName('td');
    }
    else if (typeof(theRow.cells) != 'undefined') {
        theCells = theRow.cells;
    }
    else {
        return false;
    }

    // 3. Gets the current color...
    var rowCellsCnt  = theCells.length;
    var domDetect    = null;
    var currentColor = null;
    var newColor     = null;
    // 3.1 ... with DOM compatible browsers except Opera that does not return
    //         valid values with "getAttribute"
    if (typeof(window.opera) == 'undefined'
        && typeof(theCells[0].getAttribute) != 'undefined') {
        currentColor = theCells[0].getAttribute('bgcolor');
        domDetect    = true;
    }
    // 3.2 ... with other browsers
    else {
        currentColor = theCells[0].style.backgroundColor;
        domDetect    = false;
    } // end 3

    // 3.3 ... Opera changes colors set via HTML to rgb(r,g,b) format so fix it
    if (currentColor.indexOf("rgb") >= 0)
    {
        var rgbStr = currentColor.slice(currentColor.indexOf('(') + 1,
                                     currentColor.indexOf(')'));
        var rgbValues = rgbStr.split(",");
        currentColor = "#";
        var hexChars = "0123456789ABCDEF";
        for (var i = 0; i < 3; i++)
        {
            var v = rgbValues[i].valueOf();
            currentColor += hexChars.charAt(v/16) + hexChars.charAt(v%16);
        }
    }

    // 4. Defines the new color
    // 4.1 Current color is the default one
    if (currentColor == ''
        || currentColor.toLowerCase() == theDefaultColor.toLowerCase()) {
        if (theAction == 'over' && thePointerColor != '') {
            newColor              = thePointerColor;
        }
        else if (theAction == 'click' && theMarkColor != '') {
            newColor              = theMarkColor;
            marked_row[theRowNum] = true;
            // Garvin: deactivated onclick marking of the checkbox because it's also executed
            // when an action (like edit/delete) on a single item is performed. Then the checkbox
            // would get deactived, even though we need it activated. Maybe there is a way
            // to detect if the row was clicked, and not an item therein...
            // document.getElementById('id_rows_to_delete' + theRowNum).checked = true;
        }
    }
    // 4.1.2 Current color is the pointer one
    else if (currentColor.toLowerCase() == thePointerColor.toLowerCase()
             && (typeof(marked_row[theRowNum]) == 'undefined' || !marked_row[theRowNum])) {
        if (theAction == 'out') {
            newColor              = theDefaultColor;
        }
        else if (theAction == 'click' && theMarkColor != '') {
            newColor              = theMarkColor;
            marked_row[theRowNum] = true;
            // document.getElementById('id_rows_to_delete' + theRowNum).checked = true;
        }
    }
    // 4.1.3 Current color is the marker one
    else if (currentColor.toLowerCase() == theMarkColor.toLowerCase()) {
        if (theAction == 'click') {
            newColor              = (thePointerColor != '')
                                  ? thePointerColor
                                  : theDefaultColor;
            marked_row[theRowNum] = (typeof(marked_row[theRowNum]) == 'undefined' || !marked_row[theRowNum])
                                  ? true
                                  : null;
            // document.getElementById('id_rows_to_delete' + theRowNum).checked = false;
        }
    } // end 4

    // 5. Sets the new color...
    if (newColor) {
        var c = null;
        // 5.1 ... with DOM compatible browsers except Opera
        if (domDetect) {
            for (c = 0; c < rowCellsCnt; c++) {
                theCells[c].setAttribute('bgcolor', newColor, 0);
            } // end for
        }
        // 5.2 ... with other browsers
        else {
            for (c = 0; c < rowCellsCnt; c++) {
                theCells[c].style.backgroundColor = newColor;
            }
        }
    } // end 5

    return true;
} // end of the 'setPointer()' function

function changelanguage(language){
	
	var http = getHTTPObject();
	http.open("GET", 'ChangeLanguage.php?lang='+language, true);
	http.send(null);
	
	if(language == 'en'){

		document.getElementById('language_en').style.color = "#FF6600";
		document.getElementById('language_jp').style.color = "blue";
		document.getElementById('language_vn').style.color = "blue";
		
	}else if(language == 'jp'){

		document.getElementById('language_en').style.color = "blue";
		document.getElementById('language_jp').style.color = "#FF6600";
		document.getElementById('language_vn').style.color = "blue";
		
	}else{
		
		document.getElementById('language_en').style.color = "blue";
		document.getElementById('language_jp').style.color = "blue";
		document.getElementById('language_vn').style.color = "#FF6600";
		
	}
	
	delete http;
	setTimeout("window.location.href=window.location.href",100);
	
}

function getHTTPObject() { 
	var xmlhttp; 
	if(window.XMLHttpRequest){ 
		xmlhttp = new XMLHttpRequest(); 
	}else if (window.ActiveXObject){ 
		xmlhttp=new ActiveXObject("Microsoft.XMLHTTP"); 
		if (!xmlhttp){ 
		 	xmlhttp=new ActiveXObject("Msxml2.XMLHTTP"); 
		} 
	} 
	return xmlhttp;  
}
