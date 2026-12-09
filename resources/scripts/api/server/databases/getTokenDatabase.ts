import http from '@/api/http';

export interface PhpMyAdminToken {
    encryption: string;
    url: string;
    cookie_domain: string;
    cookie_name: string;
}

export default (uuid: string, database: string): Promise<PhpMyAdminToken> => {
    return http.post(`/api/client/servers/${uuid}/databases/${database}/get-token`).then(({ data }) => data.data);
};
