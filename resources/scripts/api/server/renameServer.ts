import http from '@/api/http';

export default (uuid: string, name: string, description?: string, webhookUrl?: string | null): Promise<void> => {
    return new Promise((resolve, reject) => {
        // Leave the key out when the caller cannot change the webhook. This keeps
        // the value that the server owner has stored.
        const body: Record<string, string | null | undefined> = { name, description };
        if (webhookUrl !== undefined) {
            body.webhook_url = webhookUrl || null;
        }

        http.post(`/api/client/servers/${uuid}/settings/rename`, body)
            .then(() => resolve())
            .catch(reject);
    });
};
