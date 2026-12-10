import http from '@/api/http';

export interface ServerDatabaseBackup {
    id: number;
    database: string | null;
    name: string;
    bytes: number;
    createdAt: Date;
}

export default (uuid: string): Promise<ServerDatabaseBackup[]> => {
    return new Promise((resolve, reject) => {
        http.get(`/api/client/servers/${uuid}/databases/backups`)
            .then(({ data }) =>
                resolve(
                    (data.data || []).map((item: any) => ({
                        id: item.attributes.id,
                        database: item.attributes.database,
                        name: item.attributes.name,
                        bytes: item.attributes.bytes,
                        createdAt: new Date(item.attributes.created_at),
                    }))
                )
            )
            .catch(reject);
    });
};
