import http from '@/api/http';

export default (uuid: string, name: string, description?: string, webhookUrl?: string | null): Promise<void> => {
    return new Promise((resolve, reject) => {
        http.post(`/api/client/servers/${uuid}/settings/rename`, {
            name,
            description,
            webhook_url: webhookUrl || null,
        })
            .then(() => resolve())
            .catch(reject);
    });
};
