import Welcome from './components/site/Welcome';
import ListCd from './components/cd/ListCd';
import Login from './components/auth/Login';
import UserDashboard from './components/user/Dashboard';
import ScanBarcode from './components/scan/ScanBarcodes';
import RandomCd from './components/cd/RandomCd';
import store from './store'

    export default [
    {
        path: '/',
        name: 'welcome',
        component: Welcome,
    },
    {
        path: '/cd',
        name: 'listcd',
        component: ListCd,
    },
    {
        path: '/randomcd',
        name: 'randomcd',
        component: RandomCd,
    },
    {
        path: '/login',
        name: 'login',
        component: Login,
    },
    {
        path: '/scan/barcodes',
        name: 'scanbarcodes',
        component: ScanBarcode,
    },
    {
        path: '/scan/barcode',
        name: 'barcode',
        component: ScanBarcode,
    },
    {
        path: '/user/dashboard',
        name: 'userdashboard',
        component: UserDashboard,
        beforeEnter: (to, from, next) => {
            if (!store.getters['auth/authenticated']) {
                return next({
                    name: 'login'
                })
            }
            next()
        }
    }
];