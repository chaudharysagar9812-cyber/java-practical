import javax.swing.*;
class DemoMenu
{
    public DemoMenu()
    {
        JFrame f= new JFrame();
        JMenuBar mb= new JMenuBar();
        JMenu m1= new JMenu("FILE");
        JMenu m2= new JMenu("EDIT");
        JMenuItem i1= new JMenuItem ("open");
        JMenuItem i2= new JMenuItem ("save");
        m1.add(i1); m1 . add(i2);
        mb.add (m1); mb . add(m2);
        f.setJMenuBar(mb);
        f.setSize(300,400);
        f.setVisible(true);
        f.setLayout(null);
    }
    public static void main(String[] args) {
        
        new DemoMenu();
    }
}

