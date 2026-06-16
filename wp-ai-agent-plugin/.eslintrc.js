module.exports = {
    env: {
        browser: true,
        es2021: true,
        jquery: true,
        node: true
    },
    extends: [
        'eslint:recommended',
        'plugin:wordpress/recommended'
    ],
    parserOptions: {
        ecmaVersion: 12,
        sourceType: 'module'
    },
    rules: {
        'no-console': 'warn',
        'no-unused-vars': 'warn',
        'indent': ['error', 4],
        'quotes': ['error', 'single'],
        'semi': ['error', 'always']
    },
    globals: {
        'wp': 'readonly',
        'ajaxurl': 'readonly',
        'wpAiAgentConfig': 'readonly'
    }
};
