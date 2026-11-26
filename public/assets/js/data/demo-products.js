const image = (number) => `/assets/img/produtos/p-${number}.jpg`;

export const demoProducts = [
    {
        id: 'rosa-velours', name: 'Rosa Velours', category: 'floral',
        description: 'Floral sensual e sofisticado.', priceCents: 45990,
        imageSrc: image(1), alternateImageSrc: image(3),
    },
    {
        id: 'amour-intense', name: 'Amour Intense', category: 'doce',
        description: 'Doce, envolvente e marcante.', priceCents: 48990,
        imageSrc: image(2),
    },
    {
        id: 'rosee-signature', name: 'Rosée Signature', category: 'floral',
        description: 'Rosas frescas com fundo aveludado.', priceCents: 41990,
        imageSrc: image(4),
    },
    {
        id: 'noir-elegance', name: 'Noir Élégance', category: 'exclusivos',
        description: 'Orquídea e baunilha para a noite.', priceCents: 52990,
        imageSrc: image(5),
    },
    {
        id: 'eclat-dore', name: 'Éclat Doré', category: 'doce',
        description: 'Baunilha quente com toque cítrico.', priceCents: 43990,
        imageSrc: image(6),
    },
    {
        id: 'rouge-intensite', name: 'Rouge Intensité', category: 'exclusivos',
        description: 'Rosas vermelhas e especiarias.', priceCents: 49990,
        imageSrc: image(7), unavailable: true,
    },
    {
        id: 'vert-elixir', name: 'Vert Élixir', category: 'amadeirado',
        description: 'Madeiras leves com limão fresco.', priceCents: 41990,
        imageSrc: image(8),
    },
    {
        id: 'bleu-minuit', name: 'Bleu Minuit', category: 'amadeirado',
        description: 'Lavanda, cítricos e fundo amadeirado.', priceCents: 46990,
        imageSrc: image(9),
    },
];
