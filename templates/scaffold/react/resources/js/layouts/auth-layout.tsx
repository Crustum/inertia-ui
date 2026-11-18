import AuthCardLayout from '@/layouts/auth/auth-card-layout';
import AuthSimpleLayout from '@/layouts/auth/auth-simple-layout';
import AuthSplitLayout from '@/layouts/auth/auth-split-layout';
import type { AuthLayoutProps, AuthLayoutVariant } from '@/types';

export default function AuthLayout({
    title = '',
    description = '',
    variant = 'simple',
    children,
}: AuthLayoutProps & { variant?: AuthLayoutVariant }) {
    const Layout =
        variant === 'card'
            ? AuthCardLayout
            : variant === 'split'
              ? AuthSplitLayout
              : AuthSimpleLayout;

    return (
        <Layout title={title} description={description}>
            {children}
        </Layout>
    );
}
