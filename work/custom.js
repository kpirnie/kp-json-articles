jQuery( document ).ready( function( ) { 
    jQuery( 'a[href*="art_sync"]').each( function( ) {
        jQuery( this ).click( function( e ) {               
            e.preventDefault( );
            
            var _r = confirm( "This may take some time, please have patience!" );
            if ( _r == true )   {  
                window.location = jQuery( this ).attr( 'href' );
            }
        } );
    } );
} );