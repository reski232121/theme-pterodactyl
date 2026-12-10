import http from '@/api/http';

/**
 * Download a SQL dump through the client API. A plain link would not carry the
 * session, so the file is fetched as a blob and saved by the browser.
 */
export default (uuid: string, id: number): Promise<void> => {
    return http
        .get(`/api/client/servers/${uuid}/databases/backups/${id}/download`, { responseType: 'blob' })
        .then(({ data, headers }) => {
            const name = /filename="?([^";]+)"?/i.exec(String(headers['content-disposition'] || ''))?.[1];
            const url = window.URL.createObjectURL(new Blob([data]));
            const link = document.createElement('a');

            link.href = url;
            link.download = name || `database-backup-${id}.sql`;
            document.body.appendChild(link);
            link.click();
            link.remove();
            window.URL.revokeObjectURL(url);
        });
};
