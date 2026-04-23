const { registerPaymentMethod } = window.wc.wcBlocksRegistry;
const { getSetting } = window.wc.wcSettings;

const settings = getSetting( 'cashapp_manual_data', {} );

const CashAppContent = () => {
    const elements = [];

    if ( settings.cashtag ) {
        elements.push(
            window.wp.element.createElement(
                'p',
                { style: { margin: '8px 0' } },
                'Send payment to ',
                window.wp.element.createElement( 'strong', null, settings.cashtag ),
                ' on Cash App.'
            )
        );
    }

    if ( settings.instructions ) {
        elements.push(
            window.wp.element.createElement(
                'p',
                { style: { margin: '4px 0', color: '#555' } },
                settings.instructions
            )
        );
    }

    if ( settings.qr_code_url ) {
        elements.push(
            window.wp.element.createElement(
                'img',
                {
                    src: settings.qr_code_url,
                    alt: 'Cash App QR Code',
                    style: {
                        maxWidth: '150px',
                        display: 'block',
                        marginTop: '12px',
                        borderRadius: '8px',
                    }
                }
            )
        );
    }

    return window.wp.element.createElement(
        'div',
        { style: { padding: '10px 0' } },
        ...elements
    );
};

registerPaymentMethod({
    name: 'cashapp_manual',
    label: settings.title || 'Cash App',
    content: Object.freeze( window.wp.element.createElement( CashAppContent, null ) ),
    edit: Object.freeze( window.wp.element.createElement( CashAppContent, null ) ),
    canMakePayment: () => true,
    ariaLabel: 'Cash App',
    supports: { features: [ 'products' ] },
});
