import Sidebar from "./Components/Sidebar";
import Top from "./Components/Top";
import { useTranslation } from 'react-i18next';

const App = () => {
    const { t } = useTranslation();

    return <>
        <Sidebar />
        <Top />
        <>{t('welcome')}</>
    </>;
};

export default App;
