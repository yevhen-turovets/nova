import Echo from '@ably/laravel-echo';
import * as Ably from 'ably';


const ablyKey = import.meta.env.VITE_ABLY_PUBLIC_KEY

const echo = new Echo({
    broadcaster: 'ably',
    client: new Ably.Realtime(ablyKey),
});


echo.connector.ably.connection.on((stateChange: any) => {
    if (stateChange.current === 'connected') {
        console.log('connected to ably server');
    }
});

export default echo
