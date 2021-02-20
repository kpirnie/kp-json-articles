jQuery( document ).ready( function( ) { 

    // for each sync link
    jQuery( 'a[href*="art_sync"]').each( function( ) {

        // on clicking it...
        jQuery( this ).on( 'click', function( e ) {  

            // prevent the default action
            e.preventDefault( );
            
            // popup a confirmation message
            var _r = confirm( "This may take some time, please have patience!" );

            // if it's acceptable to the end user
            if ( _r == true )   {  

                // redirect to where it is we're going according to the link clicked
                window.location = jQuery( this ).attr( 'href' );
            }

        } );

    } );

} );
