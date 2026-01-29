import { __ } from '@wordpress/i18n';
import { Button } from '@wordpress/components';

function Dashboard() {
    return (
		<>
            <h1>{ __( 'Test Plugin Dashboard', 'test-plugin' ) }</h1>
            <p>{ __( 'Welcome to the Test Plugin dashboard!', 'test-plugin' ) }</p>
            <Button>Click Me!</Button>
        </>
    );
}

export default Dashboard;
