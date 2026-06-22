db = db.getSiblingDB('cfepmp');

db.users.createIndex({ email: 1 }, { unique: true });
db.formations.createIndex({ statut: 1, date_creation: -1 });
db.sessions.createIndex({ statut: 1, date_debut: 1 });
db.inscriptions.createIndex({ 'etudiant.etudiant_id': 1, statut: 1 });
db.inscriptions.createIndex({ 'session.session_id': 1, statut: 1 });
db.documents.createIndex({ session_id: 1, date_depot: -1 });
db.attestations.createIndex({ code_verification: 1 }, { unique: true });
db.articles.createIndex({ statut: 1, date_creation: -1 });
db.actualites.createIndex({ date_creation: -1 });
db.evenements.createIndex({ statut: 1, date_evenement: 1 });
db.messages.createIndex({ statut: 1, date_envoi: -1 });
db.notifications.createIndex({ user_id: 1, lu: 1, date_creation: -1 });
