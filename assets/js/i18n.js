import i18n from 'i18next';
import { initReactI18next } from 'react-i18next';
import resourcesToBackend from 'i18next-resources-to-backend';

i18n
    .use(resourcesToBackend((language, namespace) =>
        import(`./locales/${language}/${namespace}.json`)
    ))
    .use(initReactI18next) // passes i18n down to react-i18next
    .init({
        lng: 'en', // if you're using a language detector, do not define lng
        interpolation: {
            // React escapes what it renders; escape t() output yourself
            // before dangerouslySetInnerHTML
            escapeValue: false
        }
    });

export default i18n;
