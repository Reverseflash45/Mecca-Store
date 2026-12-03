import { Head } from '@inertiajs/react';
import { ImageOff } from 'lucide-react';
import type { ReactNode } from 'react';
import { useMemo, useState } from 'react';
import { Button } from '@/components/ui/button';
import StorefrontLayout from '@/layouts/storefront-layout';
import { cn } from '@/lib/utils';
import type {
    StorefrontMedia,
    StorefrontProduct,
    StorefrontVariant,
} from '@/types/storefront-catalog';

const rupiah = new Intl.NumberFormat('id-ID', {
    style: 'currency',
    currency: 'IDR',
    maximumFractionDigits: 0,
});

function unique(values: (string | null)[]): string[] {
    return [...new Set(values.filter((v): v is string => Boolean(v)))];
}

export default function ProductDetail({
    product,
    media,
    variants,
    default_variant_id,
}: {
    product: StorefrontProduct;
    media: StorefrontMedia[];
    variants: StorefrontVariant[];
    default_variant_id: number | null;
}) {
    const initial = variants.find((v) => v.id === default_variant_id) ?? null;
    const [size, setSize] = useState<string | null>(initial?.size ?? null);
    const [color, setColor] = useState<string | null>(initial?.color ?? null);
    const [activeMedia, setActiveMedia] = useState(0);

    const sizes = useMemo(
        () => unique(variants.map((v) => v.size)),
        [variants],
    );
    const colors = useMemo(
        () => unique(variants.map((v) => v.color)),
        [variants],
    );

    // Hanya memilih baris varian dari server; tidak menghitung harga (AD-10).
    const selected =
        variants.find(
            (v) =>
                (sizes.length === 0 || v.size === size) &&
                (colors.length === 0 || v.color === color),
        ) ?? null;

    const optionSoldOut = (kind: 'size' | 'color', value: string) =>
        variants
            .filter(
                (v) =>
                    v[kind] === value &&
                    (kind === 'size'
                        ? colors.length === 0 || v.color === color
                        : sizes.length === 0 || v.size === size),
            )
            .every((v) => v.sold_out);

    const optionExists = (kind: 'size' | 'color', value: string) =>
        variants.some(
            (v) =>
                v[kind] === value &&
                (kind === 'size'
                    ? colors.length === 0 || v.color === color
                    : sizes.length === 0 || v.size === size),
        );

    const image = media[activeMedia];

    return (
        <>
            <Head title={product.name} />

            <div className="grid gap-6 md:grid-cols-2">
                <section aria-label="Foto produk" className="space-y-3">
                    <div className="aspect-[4/5] overflow-hidden rounded-xl bg-muted">
                        {image ? (
                            <img
                                src={image.url}
                                alt={image.alt}
                                className="size-full object-cover"
                            />
                        ) : (
                            <div className="flex size-full items-center justify-center text-muted-foreground">
                                <ImageOff className="size-10" aria-hidden />
                                <span className="sr-only">Belum ada foto</span>
                            </div>
                        )}
                    </div>
                    {media.length > 1 && (
                        <div className="flex gap-2 overflow-x-auto">
                            {media.map((item, index) => (
                                <button
                                    key={item.id}
                                    type="button"
                                    onClick={() => setActiveMedia(index)}
                                    aria-label={`Lihat foto ${index + 1}`}
                                    aria-pressed={index === activeMedia}
                                    className={cn(
                                        'size-16 shrink-0 overflow-hidden rounded-md border-2',
                                        index === activeMedia
                                            ? 'border-primary'
                                            : 'border-transparent',
                                    )}
                                >
                                    <img
                                        src={item.url}
                                        alt=""
                                        className="size-full object-cover"
                                    />
                                </button>
                            ))}
                        </div>
                    )}
                </section>

                <section className="space-y-5">
                    <div className="space-y-1">
                        {product.category && (
                            <p className="text-xs font-semibold tracking-wide text-muted-foreground uppercase">
                                {product.category}
                            </p>
                        )}
                        <h1 className="text-2xl font-semibold">
                            {product.name}
                        </h1>
                        {selected && (
                            <p className="text-xl font-semibold text-primary">
                                {rupiah.format(selected.price)}
                            </p>
                        )}
                        {selected?.agent_price !== undefined && (
                            <p className="text-sm">
                                Harga agen:{' '}
                                <strong>
                                    {rupiah.format(selected.agent_price)}
                                </strong>
                            </p>
                        )}
                    </div>

                    {sizes.length > 0 && (
                        <fieldset className="space-y-2">
                            <legend className="text-sm font-medium">
                                Ukuran
                            </legend>
                            <div className="flex flex-wrap gap-2">
                                {sizes.map((value) => (
                                    <button
                                        key={value}
                                        type="button"
                                        onClick={() => setSize(value)}
                                        disabled={!optionExists('size', value)}
                                        aria-pressed={size === value}
                                        className={cn(
                                            'min-w-11 rounded-md border px-3 py-2 text-sm disabled:opacity-40',
                                            size === value &&
                                                'border-primary bg-primary text-primary-foreground',
                                            optionSoldOut('size', value) &&
                                                'line-through',
                                        )}
                                    >
                                        {value}
                                    </button>
                                ))}
                            </div>
                        </fieldset>
                    )}

                    {colors.length > 0 && (
                        <fieldset className="space-y-2">
                            <legend className="text-sm font-medium">
                                Warna
                                {color && (
                                    <span className="text-muted-foreground">
                                        {' '}
                                        · {color}
                                    </span>
                                )}
                            </legend>
                            <div className="flex flex-wrap gap-2">
                                {colors.map((value) => (
                                    <button
                                        key={value}
                                        type="button"
                                        onClick={() => setColor(value)}
                                        disabled={!optionExists('color', value)}
                                        aria-pressed={color === value}
                                        className={cn(
                                            'rounded-md border px-3 py-2 text-sm disabled:opacity-40',
                                            color === value &&
                                                'border-primary bg-primary text-primary-foreground',
                                            optionSoldOut('color', value) &&
                                                'line-through',
                                        )}
                                    >
                                        {value}
                                    </button>
                                ))}
                            </div>
                        </fieldset>
                    )}

                    <div
                        className="space-y-1 text-sm"
                        aria-live="polite"
                        data-testid="variant-summary"
                    >
                        {selected === null ? (
                            <p className="text-muted-foreground">
                                Kombinasi ini tidak tersedia.
                            </p>
                        ) : selected.sold_out ? (
                            <p className="font-medium text-destructive">
                                Sold out untuk {selected.sku}.
                            </p>
                        ) : selected.available === null ? (
                            <p>
                                {selected.stock_status === 'low'
                                    ? 'Stok menipis'
                                    : 'Stok tersedia'}{' '}
                                untuk{' '}
                                {[selected.color, selected.size]
                                    .filter(Boolean)
                                    .join(' · ') || selected.sku}
                                .
                            </p>
                        ) : (
                            <p>
                                Stok tersisa {selected.available} untuk{' '}
                                {[selected.color, selected.size]
                                    .filter(Boolean)
                                    .join(' · ') || selected.sku}
                                .
                            </p>
                        )}
                        {selected && (
                            <p className="text-muted-foreground">
                                SKU {selected.sku} · Berat{' '}
                                {selected.weight_gram} gram
                            </p>
                        )}
                    </div>

                    {/* Penambahan ke cart ditangani Story 3.1; server tetap menolak SKU habis. */}
                    <Button
                        className="w-full"
                        size="lg"
                        disabled={selected === null || selected.sold_out}
                    >
                        {selected?.sold_out || product.sold_out
                            ? 'Sold out'
                            : 'Tambah ke Cart'}
                    </Button>

                    {product.description && (
                        <div className="space-y-2 border-t pt-4">
                            <h2 className="text-sm font-semibold">
                                Detail & bahan
                            </h2>
                            <p className="text-sm whitespace-pre-line text-muted-foreground">
                                {product.description}
                            </p>
                        </div>
                    )}
                </section>
            </div>
        </>
    );
}

ProductDetail.layout = (page: ReactNode) => (
    <StorefrontLayout>{page}</StorefrontLayout>
);
