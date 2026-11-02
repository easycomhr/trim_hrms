$(function () { 
	// Dock initialize
	
	$('#dock').Fisheye(
		{
			maxWidth: 40,
			items: 'a',
			itemsText: 'span',
			container: '.dock-container',
			itemWidth: jQuery.browser.msie ? 75 : 65,
			proximity: 40,
			alignment : 'left',
			valign: 'bottom',
			halign : 'center',
			distance: jQuery.browser.msie ? -5 : 0
					
		}
	);
});