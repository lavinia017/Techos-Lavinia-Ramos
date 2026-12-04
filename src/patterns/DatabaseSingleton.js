class DatabaseSingleton {
  static #instance = null;

  constructor() {
    if (DatabaseSingleton.#instance) {
      return DatabaseSingleton.#instance;
    }
    this.connectionConfig = {
      host: process.env.DB_HOST || '127.0.0.1',
      database: process.env.DB_NAME || 'techos'
    };
    DatabaseSingleton.#instance = this;
  }

  static getInstance() {
    if (!DatabaseSingleton.#instance) {
      DatabaseSingleton.#instance = new DatabaseSingleton();
    }
    return DatabaseSingleton.#instance;
  }
}

module.exports = DatabaseSingleton;
