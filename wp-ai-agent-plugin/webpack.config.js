const path = require('path');

module.exports = {
    entry: {
        'admin-script': './assets/js/admin-script.js',
        'frontend-script': './assets/js/frontend-script.js',
        'ai-chat': './assets/js/ai-chat.js'
    },
    output: {
        filename: '[name].js',
        path: path.resolve(__dirname, 'dist/js'),
        clean: true
    },
    resolve: {
        alias: {
            '@': path.resolve(__dirname, 'assets/js')
        }
    },
    module: {
        rules: [
            {
                test: /\.js$/,
                exclude: /node_modules/,
                use: {
                    loader: 'babel-loader',
                    options: {
                        presets: ['@babel/preset-env']
                    }
                }
            }
        ]
    },
    mode: process.env.NODE_ENV === 'production' ? 'production' : 'development',
    devtool: process.env.NODE_ENV === 'production' ? false : 'source-map'
};
