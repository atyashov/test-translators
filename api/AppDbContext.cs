using Microsoft.EntityFrameworkCore;

public class AppDbContext : DbContext
{
    public AppDbContext(DbContextOptions<AppDbContext> options) : base(options) { }

    public DbSet<Translator> Translators { get; set; }
    public DbSet<Task> Tasks { get; set; }
    public DbSet<TaskTranslator> TaskTranslators { get; set; }

    protected override void OnModelCreating(ModelBuilder modelBuilder)
    {
        modelBuilder.Entity<TaskTranslator>()
            .HasKey(tt => new { tt.TaskId, tt.TranslatorId });

        modelBuilder.Entity<TaskTranslator>()
            .HasOne(tt => tt.Task)
            .WithMany(t => t.TaskTranslators)
            .HasForeignKey(tt => tt.TaskId);

        modelBuilder.Entity<TaskTranslator>()
            .HasOne(tt => tt.Translator)
            .WithMany(t => t.TaskTranslators)
            .HasForeignKey(tt => tt.TranslatorId);
    }
}