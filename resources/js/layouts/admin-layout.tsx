import type { ReactNode } from 'react';

export default function AdminLayout({ children }: { children: ReactNode }) {
    return (
        <div className="flex min-h-svh flex-col bg-muted/40 text-foreground">
            <header className="sticky top-0 z-10 border-b bg-background">
                <div className="flex h-14 items-center px-4">
                    <span className="font-semibold text-primary">
                        Admin Danis Boutique
                    </span>
                </div>
            </header>
            <main className="flex-1 p-4 md:p-6">{children}</main>
        </div>
    );
}
