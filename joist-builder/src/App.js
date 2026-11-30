import {useState, useEffect} from '@wordpress/element';
import apiFetch from '@wordpress/api-fetch';

export default function App() {
    const [text, setText] = useState('');
    const [status, setStatus] = useState('Loading...');

    //load the saved layout when the page opens.
    useEffect(  () => {
        apiFetch({path: '/joist/v1/layout'})
            .then((data) => {
                setText(data.text);
                setStatus('');
            })
            .catch( () => setStatus('Could not load layout.'));
    },[]);

    const save = () => {
        setStatus('Saving...');
        apiFetch({
            path: '/joist/v1/layout',
            method: 'POST',
            data: {text},
        })
            .then(  () => setStatus('Saved.'))
            .catch( () => setStatus('Could not save.'));
    }
    return (
        <div>
            <h1>Joist Builder</h1>
            <input
                type="text"
                value={ text }
                onChange={ (e) => setText(e.target.value)}
            />
            <button className="button button-primary" onClick={save}>
                Save
            </button>
            <p>{status}</p>
        </div>
    );
}